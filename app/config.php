<?php

declare(strict_types=1);

/**
 * Evervance application configuration.
 *
 * Put server-specific credentials in app/config.local.php. That file is
 * intentionally ignored by Git. Keep app/ outside the public web root.
 */
$config = [
    'app' => [
        'name' => 'Evervance Company Limited',
        'environment' => 'production',
        'debug' => false,
        'url' => 'https://example.com',
        'timezone' => 'Africa/Dar_es_Salaam',
    ],
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'cpaneluser_database',
        'username' => 'cpaneluser_dbuser',
        'password' => 'change-this-database-password',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'connect_timeout' => 5,
    ],
    'session' => [
        'name' => 'evervance_session',
        'lifetime' => 7200,
        'secure' => true,
        'same_site' => 'Lax',
    ],
    'maps' => [
        'tile_url' => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        'routing_url' => 'https://router.project-osrm.org',
    ],
    'company' => [
        'legal_name' => 'Evervance Company Limited',
        'address' => '',
        'phone' => '',
        'whatsapp' => '',
        'email' => '',
        'business_hours' => 'Monday-Friday, 08:00-17:00',
    ],
];

$localConfigFile = __DIR__ . '/config.local.php';
if (is_file($localConfigFile)) {
    $localConfig = require $localConfigFile;
    if (!is_array($localConfig)) {
        throw new RuntimeException('app/config.local.php must return an array.');
    }
    $config = array_replace_recursive($config, $localConfig);
}

$timezone = (string) ($config['app']['timezone'] ?? 'Africa/Dar_es_Salaam');
if (in_array($timezone, timezone_identifiers_list(), true)) {
    date_default_timezone_set($timezone);
}

$config['app']['url'] = rtrim((string) $config['app']['url'], '/');
$config['maps']['routing_url'] = rtrim((string) $config['maps']['routing_url'], '/');

return $config;
