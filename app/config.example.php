<?php

declare(strict_types=1);

// Copy this file to config.local.php and enter server-specific values.
return [
    'app' => [
        'url' => 'https://example.com',
    ],
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'cpaneluser_database',
        'username' => 'cpaneluser_dbuser',
        'password' => 'change-this-database-password',
    ],
    'maps' => [
        'provider' => 'here',
        'here_api_key' => 'YOUR_HERE_API_KEY',
        'here_app_id' => '',
    ],
];
