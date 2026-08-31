<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class SiteSettingsService
{
    public static function all(): array
    {
        $pdo=Database::getConnection();if(!$pdo){return [];}$rows=$pdo->query('SELECT setting_key,setting_value,updated_at FROM site_settings ORDER BY setting_key')->fetchAll();$result=[];foreach($rows as $row){$result[$row['setting_key']]=$row;}return $result;
    }

    public static function save(array $settings, string $user = 'admin', ?string $ip = null): void
    {
        $pdo=Database::getConnection();if(!$pdo){throw new RuntimeException('Database connection is unavailable.');}
        $stmt=$pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(:key,:value) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $audit=$pdo->prepare('INSERT INTO site_settings_activity(setting_key,old_value,new_value,performed_by,ip_address) VALUES(:key,:old_value,:new_value,:user,:ip)');
        foreach($settings as $key=>$value){if(!preg_match('/^[a-z][a-z0-9_.-]{1,99}$/',$key)){continue;}$value=trim((string)$value);$oldQuery=$pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key=:key');$oldQuery->execute(['key'=>$key]);$old=$oldQuery->fetchColumn();if($old!==false&&(string)$old===$value){continue;}$stmt->execute(['key'=>$key,'value'=>$value]);$audit->execute(['key'=>$key,'old_value'=>$old===false?null:$old,'new_value'=>$value,'user'=>$user,'ip'=>$ip]);}
    }

    public static function activity(int $limit = 50): array
    {
        $pdo=Database::getConnection();if(!$pdo){return [];}$stmt=$pdo->prepare('SELECT * FROM site_settings_activity ORDER BY created_at DESC,id DESC LIMIT :limit');$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->execute();return $stmt->fetchAll();
    }
}
