<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class LegalPageService
{
    public static function all(): array
    {
        $pdo=self::connection();return $pdo->query('SELECT * FROM legal_pages ORDER BY title')->fetchAll();
    }

    public static function find(string $slug, bool $publishedOnly=true): ?array
    {
        if(!preg_match('/^[a-z0-9-]{2,60}$/',$slug)){return null;}$sql='SELECT * FROM legal_pages WHERE slug=:slug'.($publishedOnly?' AND is_published=1':'').' LIMIT 1';$stmt=self::connection()->prepare($sql);$stmt->execute(['slug'=>$slug]);$page=$stmt->fetch();return $page?:null;
    }

    public static function update(string $slug,array $payload,string $user,?string $ip): void
    {
        $current=self::find($slug,false);if(!$current){throw new RuntimeException('Legal page not found.');}$changes=[];$params=['id'=>$current['id'],'title'=>trim((string)($payload['title']??'')),'summary'=>trim((string)($payload['summary']??'')),'content'=>trim((string)($payload['content']??'')),'published'=>isset($payload['is_published'])?1:0,'user'=>$user];if($params['title']===''||$params['content']===''){throw new InvalidArgumentException('Title and content are required.');}foreach(['title','summary','content'] as $field){if((string)$current[$field]!==$params[$field]){$changes[$field]=['old'=>$current[$field],'new'=>$params[$field]];}}if((int)$current['is_published']!==$params['published']){$changes['is_published']=['old'=>(int)$current['is_published'],'new'=>$params['published']];}if(!$changes){return;}$stmt=self::connection()->prepare('UPDATE legal_pages SET title=:title,summary=:summary,content=:content,is_published=:published,updated_by=:user WHERE id=:id');$stmt->execute($params);$audit=self::connection()->prepare('INSERT INTO legal_page_activity(legal_page_id,action,field_changes,performed_by,ip_address) VALUES(:id,"updated",:changes,:user,:ip)');$audit->execute(['id'=>$current['id'],'changes'=>json_encode($changes,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),'user'=>$user,'ip'=>$ip]);
    }

    public static function activity(int $pageId,int $limit=20): array
    {
        $stmt=self::connection()->prepare('SELECT * FROM legal_page_activity WHERE legal_page_id=:id ORDER BY created_at DESC,id DESC LIMIT :limit');$stmt->bindValue(':id',$pageId,PDO::PARAM_INT);$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->execute();return $stmt->fetchAll();
    }

    private static function connection(): PDO
    {
        $pdo=Database::getConnection();if(!$pdo){throw new RuntimeException('Database connection is unavailable.');}return $pdo;
    }
}
