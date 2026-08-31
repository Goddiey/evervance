<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class CorridorService
{
    public static function findActive(string $key): ?array
    {
        if (!preg_match('/^[a-z0-9-]{2,50}$/', $key)) {
            return null;
        }

        $pdo = Database::getConnection();
        if (!$pdo) {
            throw new RuntimeException('Database connection is unavailable.');
        }

        $statement = $pdo->prepare(
            'SELECT route_key, route_name, coverage_description, origin_name, destination_name, destination_latitude, destination_longitude
             FROM operating_corridors
             WHERE route_key = :route_key AND is_active = 1
             LIMIT 1'
        );
        $statement->execute(['route_key' => $key]);
        $corridor = $statement->fetch();

        return $corridor ?: null;
    }

    public static function listActive(): array
    {
        $pdo = Database::getConnection();
        if (!$pdo) {
            return [];
        }

        return $pdo->query(
            'SELECT route_key, route_name, origin_name, destination_name, destination_latitude, destination_longitude
             FROM operating_corridors
             WHERE is_active = 1
             ORDER BY display_order, route_name'
        )->fetchAll();
    }
}
