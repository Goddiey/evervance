<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/Database.php';

$pdo = Database::getConnection();
if (!$pdo) {
    fwrite(STDERR, "Unable to connect to the configured database. Check the db values in app/config.php.\n");
    exit(1);
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS `schema_migrations` (
        `migration` VARCHAR(255) NOT NULL,
        `applied_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`migration`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$applied = $pdo->query('SELECT `migration` FROM `schema_migrations`')
    ->fetchAll(PDO::FETCH_COLUMN);
$applied = array_fill_keys($applied, true);

$migrationFiles = glob(dirname(__DIR__) . '/sql/migrations/*.sql') ?: [];
sort($migrationFiles, SORT_STRING);
$count = 0;

foreach ($migrationFiles as $migrationFile) {
    $migration = basename($migrationFile);
    if (isset($applied[$migration])) {
        echo "Already applied: {$migration}\n";
        continue;
    }

    $sql = file_get_contents($migrationFile);
    if ($sql === false || trim($sql) === '') {
        fwrite(STDERR, "Migration is empty or unreadable: {$migration}\n");
        exit(1);
    }

    echo "Applying: {$migration}\n";

    try {
        $pdo->exec($sql);
        $statement = $pdo->prepare(
            'INSERT INTO `schema_migrations` (`migration`) VALUES (:migration)'
        );
        $statement->execute(['migration' => $migration]);
        $count++;
    } catch (Throwable $exception) {
        fwrite(STDERR, "Migration failed ({$migration}): {$exception->getMessage()}\n");
        exit(1);
    }
}

echo $count === 0
    ? "Database is up to date.\n"
    : "Applied {$count} migration(s).\n";
