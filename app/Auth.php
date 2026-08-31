<?php

declare(strict_types=1);

class Auth
{
    public static function ensureAdmin(): void
    {
        self::startSession();

        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: /admin');
            exit;
        }
    }

    public static function attemptLogin(string $username, string $password): bool
    {
        $config = require __DIR__ . '/config.php';
        $adminUser = $config['app']['admin_user'];
        $adminHash = $config['app']['admin_pass_hash'];

        if ($username !== $adminUser) {
            return false;
        }

        if (!password_verify($password, $adminHash)) {
            return false;
        }

        self::startSession();

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $adminUser;

        return true;
    }

    public static function logout(): void
    {
        self::startSession();

        $_SESSION = [];
        session_destroy();
    }

    public static function user(): string
    {
        self::startSession();
        return (string) ($_SESSION['admin_user'] ?? 'admin');
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::startSession();
        return is_string($token) && hash_equals(self::csrfToken(), $token);
    }

    private static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }

        $config = require __DIR__ . '/config.php';
        $session = $config['session'];
        $sameSite = ucfirst(strtolower($session['same_site']));
        if (!in_array($sameSite, ['Lax', 'Strict', 'None'], true)) {
            $sameSite = 'Lax';
        }

        session_name($session['name']);
        session_set_cookie_params([
            'lifetime' => $session['lifetime'],
            'path' => '/',
            'secure' => $session['secure'],
            'httponly' => true,
            'samesite' => $sameSite,
        ]);
        session_start();
    }
}
