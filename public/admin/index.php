<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/Auth.php';

$needsSetup = !UserService::hasUsers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    try {
        if ($needsSetup) {
            $confirmation = (string) ($_POST['password_confirmation'] ?? '');
            if (!hash_equals($password, $confirmation)) {throw new InvalidArgumentException('The passwords do not match.');}
            $user = UserService::createFirst($username, trim((string)($_POST['display_name']??'')), $password);
            Auth::login($user);
            header('Location: /admin/dashboard.php');exit;
        }
        if (Auth::attemptLogin($username, $password)) {header('Location: /admin/dashboard.php');exit;}
        $error = 'Invalid username or password.';
    } catch (Throwable $exception) {$error=$exception->getMessage();}
} else {
    $error = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evervance Admin Login</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
    <link rel="stylesheet" href="/styles.css">
    <style>
        body { background: linear-gradient(135deg, #eef3f9, #f9fafb); }
        .login-shell {
            min-height: 100vh; display: grid; place-items: center; padding: 24px;
        }
        .login-box {
            width: min(420px, 100%); background: #fff; border: 1px solid #dfe7f0; border-radius: 20px; padding: 30px; box-shadow: 0 18px 36px rgba(29,45,79,0.08);
        }
        .login-box h1 { margin: 0 0 8px; font-size: 2rem; }
        .login-box p { margin: 0 0 20px; color: #58677d; }
        .login-form { display: grid; gap: 14px; }
        .login-form input { width: 100%; }
        .error { color: #b42318; font-weight: 600; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-box">
            <img src="/assets/brand/evervance-mark.png" alt="Evervance" style="width:72px;height:72px;object-fit:contain;margin-bottom:14px;">
            <span class="eyebrow alt">Evervance admin</span>
            <h1><?= $needsSetup ? 'Create administrator' : 'Sign in' ?></h1>
            <p><?= $needsSetup ? 'Set up the first database-managed administrator account.' : 'Use your Evervance admin account to review quote requests.' ?></p>
            <form class="login-form" method="post">
                <?php if ($needsSetup): ?><label><span>Display name</span><input type="text" name="display_name" autocomplete="name" required></label><?php endif; ?>
                <label>
                    <span>Username</span>
                    <input type="text" name="username" autocomplete="username" required>
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                <?php if ($needsSetup): ?><label><span>Confirm password</span><input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required></label><?php endif; ?>
                <button class="btn btn-primary" type="submit"><?= $needsSetup ? 'Create account' : 'Log in' ?></button>
                <?php if ($error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
