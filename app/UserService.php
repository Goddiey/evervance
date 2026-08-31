<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

class UserService
{
    public static function hasUsers(): bool {return (int)self::connection()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()>0;}

    public static function createFirst(string $username,string $displayName,string $password): array
    {
        $pdo=self::connection();$pdo->beginTransaction();
        try {
            if((int)$pdo->query('SELECT COUNT(*) FROM admin_users FOR UPDATE')->fetchColumn()>0){throw new RuntimeException('The initial administrator has already been created.');}
            self::validate($username,$displayName,$password);
            $stmt=$pdo->prepare('INSERT INTO admin_users(username,password_hash,display_name) VALUES(:username,:hash,:display_name)');
            $stmt->execute(['username'=>$username,'hash'=>password_hash($password,PASSWORD_DEFAULT),'display_name'=>$displayName]);
            $user=['id'=>(int)$pdo->lastInsertId(),'username'=>$username,'display_name'=>$displayName];$pdo->commit();return $user;
        } catch(Throwable $e){if($pdo->inTransaction()){$pdo->rollBack();}throw $e;}
    }

    public static function authenticate(string $username,string $password): ?array
    {
        $stmt=self::connection()->prepare('SELECT id,username,password_hash,display_name FROM admin_users WHERE username=:username AND is_active=1 LIMIT 1');$stmt->execute(['username'=>$username]);$user=$stmt->fetch();
        if(!$user||!password_verify($password,(string)$user['password_hash'])){return null;}
        if(password_needs_rehash((string)$user['password_hash'],PASSWORD_DEFAULT)){self::connection()->prepare('UPDATE admin_users SET password_hash=:hash WHERE id=:id')->execute(['hash'=>password_hash($password,PASSWORD_DEFAULT),'id'=>$user['id']]);}
        self::connection()->prepare('UPDATE admin_users SET last_login_at=NOW() WHERE id=:id')->execute(['id'=>$user['id']]);unset($user['password_hash']);return $user;
    }

    public static function updateAccount(int $id,string $username,string $displayName,string $currentPassword,string $newPassword): array
    {
        $stmt=self::connection()->prepare('SELECT password_hash FROM admin_users WHERE id=:id AND is_active=1');$stmt->execute(['id'=>$id]);$hash=$stmt->fetchColumn();
        if($hash===false||!password_verify($currentPassword,(string)$hash)){throw new InvalidArgumentException('The current password is incorrect.');}
        self::validate($username,$displayName,$newPassword===''?null:$newPassword);
        try {
            if($newPassword!==''){$sql='UPDATE admin_users SET username=:username,display_name=:display_name,password_hash=:hash WHERE id=:id';$params=['username'=>$username,'display_name'=>$displayName,'hash'=>password_hash($newPassword,PASSWORD_DEFAULT),'id'=>$id];}
            else{$sql='UPDATE admin_users SET username=:username,display_name=:display_name WHERE id=:id';$params=['username'=>$username,'display_name'=>$displayName,'id'=>$id];}
            self::connection()->prepare($sql)->execute($params);
        }catch(PDOException $e){if((string)$e->getCode()==='23000'){throw new InvalidArgumentException('That username is already in use.');}throw $e;}
        return ['id'=>$id,'username'=>$username,'display_name'=>$displayName];
    }

    private static function validate(string $username,string $displayName,?string $password): void
    {
        if(!preg_match('/^[A-Za-z0-9_.-]{3,100}$/',$username)){throw new InvalidArgumentException('Username must be 3–100 characters and use only letters, numbers, dots, dashes, or underscores.');}
        if(trim($displayName)===''||mb_strlen($displayName)>191){throw new InvalidArgumentException('Enter a valid display name.');}
        if($password!==null&&strlen($password)<12){throw new InvalidArgumentException('Password must contain at least 12 characters.');}
    }
    private static function connection(): PDO {$pdo=Database::getConnection();if(!$pdo){throw new RuntimeException('Database connection is unavailable.');}return $pdo;}
}
