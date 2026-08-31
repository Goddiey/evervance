<?php
declare(strict_types=1);
require_once __DIR__ . '/UserService.php';

class Auth
{
    public static function ensureAdmin(): void {self::startSession();if(empty($_SESSION['admin_user_id'])){header('Location: /admin');exit;}}
    public static function attemptLogin(string $username,string $password): bool {$user=UserService::authenticate($username,$password);if(!$user){return false;}self::login($user);return true;}
    public static function login(array $user): void {self::startSession();session_regenerate_id(true);$_SESSION['admin_user_id']=(int)$user['id'];$_SESSION['admin_username']=(string)$user['username'];$_SESSION['admin_display_name']=(string)$user['display_name'];}
    public static function refresh(array $user): void {self::startSession();$_SESSION['admin_username']=(string)$user['username'];$_SESSION['admin_display_name']=(string)$user['display_name'];}
    public static function logout(): void {self::startSession();$_SESSION=[];session_destroy();}
    public static function id(): int {self::startSession();return (int)($_SESSION['admin_user_id']??0);}
    public static function user(): string {self::startSession();return (string)($_SESSION['admin_display_name']??$_SESSION['admin_username']??'admin');}
    public static function username(): string {self::startSession();return (string)($_SESSION['admin_username']??'');}
    public static function csrfToken(): string {self::startSession();if(empty($_SESSION['csrf_token'])){$_SESSION['csrf_token']=bin2hex(random_bytes(32));}return (string)$_SESSION['csrf_token'];}
    public static function verifyCsrf(?string $token): bool {self::startSession();return is_string($token)&&hash_equals(self::csrfToken(),$token);}
    private static function startSession(): void {if(session_status()!==PHP_SESSION_NONE){return;}$config=require __DIR__.'/config.php';$session=$config['session'];$sameSite=ucfirst(strtolower($session['same_site']));if(!in_array($sameSite,['Lax','Strict','None'],true)){$sameSite='Lax';}session_name($session['name']);session_set_cookie_params(['lifetime'=>$session['lifetime'],'path'=>'/','secure'=>$session['secure'],'httponly'=>true,'samesite'=>$sameSite]);session_start();}
}
