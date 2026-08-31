<?php

declare(strict_types=1);

/*
 * Central application configuration.
 *
 * Server environment variables take precedence over values in the root .env
 * file. Keep real credentials in .env and use .env.example as a template.
 */
$environment = [];
$environmentFile = dirname(__DIR__) . '/.env';

if (is_readable($environmentFile)) {
    $lines = file($environmentFile, FILE_IGNORE_NEW_LINES);
    foreach ($lines ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (str_starts_with($line, 'export ')) {
            $line = substr($line, 7);
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/i', $key)) {
            continue;
        }

        if (strlen($value) >= 2) {
            $quote = $value[0];
            if (($quote === '"' || $quote === "'") && $value[strlen($value) - 1] === $quote) {
                $value = substr($value, 1, -1);
            }
        }

        $environment[$key] = $value;
    }
}

$env = static function (string $key, mixed $default = null) use ($environment): mixed {
    $value = getenv($key);

    if ($value !== false) {
        return $value;
    }

    return array_key_exists($key, $environment) ? $environment[$key] : $default;
};

$envBool = static function (string $key, bool $default = false) use ($env): bool {
    $value = $env($key);
    if ($value === null) {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? $default;
};

$adminPasswordHash = (string) $env('ADMIN_PASSWORD_HASH', '');
$adminPassword = (string) $env('ADMIN_PASSWORD', 'Evervance');

if ($adminPasswordHash === '') {
    $adminPasswordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
}

$timezone = (string) $env('APP_TIMEZONE', 'Africa/Dar_es_Salaam');
if (in_array($timezone, timezone_identifiers_list(), true)) {
    date_default_timezone_set($timezone);
}

return [
    'app' => [
        'name' => (string) $env('APP_NAME', 'Evervance Company Limited'),
        'environment' => (string) $env('APP_ENV', 'production'),
        'debug' => $envBool('APP_DEBUG', false),
        'url' => rtrim((string) $env('APP_URL', 'http://localhost'), '/'),
        'timezone' => $timezone,
        'admin_user' => (string) $env('ADMIN_USERNAME', 'Evervance'),
        'admin_pass_hash' => $adminPasswordHash,
    ],
    'db' => [
        'host' => (string) $env('DB_HOST', '127.0.0.1'),
        'port' => (int) $env('DB_PORT', 3306),
        'database' => (string) $env('DB_NAME', 'db_Evervance'),
        'username' => (string) $env('DB_USER', 'Evervance'),
        'password' => (string) $env('DB_PASS', ''),
        'charset' => (string) $env('DB_CHARSET', 'utf8mb4'),
        'collation' => (string) $env('DB_COLLATION', 'utf8mb4_unicode_ci'),
        'connect_timeout' => max(1, (int) $env('DB_CONNECT_TIMEOUT', 5)),
    ],
    'session' => [
        'name' => (string) $env('SESSION_NAME', 'evervance_session'),
        'lifetime' => max(0, (int) $env('SESSION_LIFETIME', 7200)),
        'secure' => $envBool('SESSION_SECURE_COOKIE', false),
        'same_site' => (string) $env('SESSION_SAME_SITE', 'Lax'),
    ],
    'maps' => [
        'tile_url' => (string) $env('OSM_TILE_URL', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'),
        'routing_url' => rtrim((string) $env('OSRM_ROUTING_URL', 'https://router.project-osrm.org'), '/'),
    ],
    'company' => [
        'legal_name' => (string) $env('COMPANY_NAME', 'Evervance Company Limited'),
        'address' => (string) $env('COMPANY_ADDRESS', ''),
        'phone' => (string) $env('COMPANY_PHONE', ''),
        'whatsapp' => (string) $env('COMPANY_WHATSAPP', ''),
        'email' => (string) $env('COMPANY_EMAIL', ''),
        'business_hours' => (string) $env('COMPANY_BUSINESS_HOURS', ''),
    ],
];
