<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class QuoteService
{
    public const STATUSES = ['new', 'in_review', 'quoted', 'approved', 'dispatched', 'delivered', 'closed', 'cancelled'];
    public const PRIORITIES = ['low', 'normal', 'high', 'urgent'];

    public static function create(array $payload): array
    {
        $required = ['customer_name','contact_person','telephone','email','cargo_description','cargo_weight','loading_location','delivery_destination','preferred_loading_date','required_delivery_date'];
        foreach ($required as $field) {
            if (trim((string) ($payload[$field] ?? '')) === '') {
                throw new InvalidArgumentException("Missing required field: {$field}");
            }
        }
        if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Please provide a valid email address.');
        }

        $pdo = self::connection();
        $sql = 'INSERT INTO quotes (customer_name,contact_person,telephone,email,cargo_description,cargo_weight,cargo_dimensions,packaging,loading_location,delivery_destination,preferred_loading_date,required_delivery_date,customs_status,special_handling,status,created_at) VALUES (:customer_name,:contact_person,:telephone,:email,:cargo_description,:cargo_weight,:cargo_dimensions,:packaging,:loading_location,:delivery_destination,:preferred_loading_date,:required_delivery_date,:customs_status,:special_handling,"new",NOW())';
        $stmt = $pdo->prepare($sql);
        $values = [];
        foreach (['customer_name','contact_person','telephone','email','cargo_description','cargo_weight','cargo_dimensions','packaging','loading_location','delivery_destination','preferred_loading_date','required_delivery_date','customs_status','special_handling'] as $field) {
            $values[$field] = trim((string) ($payload[$field] ?? ''));
        }
        $stmt->execute($values);
        $id = (int) $pdo->lastInsertId();
        self::logActivity($id, 'created', ['source' => ['old' => null, 'new' => 'website']], 'website');
        return ['id' => $id, 'status' => 'new'];
    }

    public static function getDashboardStats(): array
    {
        $pdo = self::connection();
        $row = $pdo->query("SELECT COUNT(*) total, SUM(status='new') new_count, SUM(status='in_review') review_count, SUM(status='quoted') quoted_count, SUM(priority='urgent') urgent_count, SUM(created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) week_count FROM quotes WHERE deleted_at IS NULL")->fetch();
        return ['total'=>(int)$row['total'],'new'=>(int)$row['new_count'],'in_review'=>(int)$row['review_count'],'quoted'=>(int)$row['quoted_count'],'urgent'=>(int)$row['urgent_count'],'week'=>(int)$row['week_count']];
    }

    public static function search(array $filters, int $page = 1, int $perPage = 20): array
    {
        $pdo = self::connection();
        $where = ['deleted_at IS NULL']; $params = [];
        $query = trim((string) ($filters['q'] ?? ''));
        if ($query !== '') { $where[] = '(customer_name LIKE :q OR contact_person LIKE :q OR email LIKE :q OR telephone LIKE :q OR loading_location LIKE :q OR delivery_destination LIKE :q OR CAST(id AS CHAR) = :exact_id)'; $params['q']="%{$query}%"; $params['exact_id']=$query; }
        if (in_array(($filters['status'] ?? ''), self::STATUSES, true)) { $where[]='status=:status'; $params['status']=$filters['status']; }
        if (in_array(($filters['priority'] ?? ''), self::PRIORITIES, true)) { $where[]='priority=:priority'; $params['priority']=$filters['priority']; }
        $clause = implode(' AND ', $where);
        $count = $pdo->prepare("SELECT COUNT(*) FROM quotes WHERE {$clause}"); $count->execute($params); $total=(int)$count->fetchColumn();
        $offset=max(0,($page-1)*$perPage);
        $stmt=$pdo->prepare("SELECT * FROM quotes WHERE {$clause} ORDER BY FIELD(priority,'urgent','high','normal','low'), created_at DESC LIMIT :limit OFFSET :offset");
        foreach($params as $key=>$value){$stmt->bindValue(':'.$key,$value);}$stmt->bindValue(':limit',$perPage,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);$stmt->execute();
        return ['items'=>$stmt->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>max(1,(int)ceil($total/$perPage))];
    }

    public static function find(int $id): ?array
    {
        $stmt=self::connection()->prepare('SELECT * FROM quotes WHERE id=:id AND deleted_at IS NULL');$stmt->execute(['id'=>$id]);$quote=$stmt->fetch();return $quote?:null;
    }

    public static function update(int $id, array $payload, string $user, ?string $ip): void
    {
        $current=self::find($id); if(!$current){throw new RuntimeException('Quote not found.');}
        $allowed=['status','priority','assigned_to','quoted_amount','quoted_currency','internal_notes','customer_name','contact_person','telephone','email','cargo_description','cargo_weight','cargo_dimensions','packaging','loading_location','delivery_destination','preferred_loading_date','required_delivery_date','customs_status','special_handling'];
        $changes=[];$sets=[];$params=['id'=>$id];
        foreach($allowed as $field){if(!array_key_exists($field,$payload)){continue;}$value=trim((string)$payload[$field]);if($field==='status'&&!in_array($value,self::STATUSES,true)){throw new InvalidArgumentException('Invalid quote status.');}if($field==='priority'&&!in_array($value,self::PRIORITIES,true)){throw new InvalidArgumentException('Invalid priority.');}if($field==='quoted_currency'&&!preg_match('/^[A-Z]{3}$/',$value)){throw new InvalidArgumentException('Currency must be a three-letter code.');}if($field==='quoted_amount'){$value=$value===''?null:(float)$value;}if((string)($current[$field]??'')===(string)($value??'')){continue;}$changes[$field]=['old'=>$current[$field]??null,'new'=>$value];$sets[]="`{$field}` = :{$field}";$params[$field]=$value;}
        if(!$sets){return;} if(isset($changes['status'])){$sets[]='status_changed_at=NOW()';}
        $stmt=self::connection()->prepare('UPDATE quotes SET '.implode(', ',$sets).' WHERE id=:id');$stmt->execute($params);self::logActivity($id,'updated',$changes,$user,$ip);
    }

    public static function archive(int $id, string $user, ?string $ip): void
    {
        $stmt=self::connection()->prepare('UPDATE quotes SET deleted_at=NOW() WHERE id=:id AND deleted_at IS NULL');$stmt->execute(['id'=>$id]);if($stmt->rowCount()){self::logActivity($id,'archived',[], $user,$ip);}
    }

    public static function activity(int $quoteId, int $limit=50): array
    {
        $stmt=self::connection()->prepare('SELECT * FROM quote_activity WHERE quote_id=:id ORDER BY created_at DESC,id DESC LIMIT :limit');$stmt->bindValue(':id',$quoteId,PDO::PARAM_INT);$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->execute();return $stmt->fetchAll();
    }

    public static function recentActivity(int $limit=12): array
    {
        $stmt=self::connection()->prepare('SELECT a.*,q.customer_name FROM quote_activity a JOIN quotes q ON q.id=a.quote_id ORDER BY a.created_at DESC,a.id DESC LIMIT :limit');$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->execute();return $stmt->fetchAll();
    }

    private static function logActivity(int $id,string $action,array $changes,string $user,?string $ip=null): void
    {
        $stmt=self::connection()->prepare('INSERT INTO quote_activity(quote_id,action,field_changes,performed_by,ip_address) VALUES(:quote_id,:action,:changes,:user,:ip)');$stmt->execute(['quote_id'=>$id,'action'=>$action,'changes'=>$changes?json_encode($changes,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES):null,'user'=>$user,'ip'=>$ip]);
    }

    private static function connection(): PDO
    {
        $pdo=Database::getConnection();if(!$pdo){throw new RuntimeException('Database connection is unavailable.');}return $pdo;
    }
}
