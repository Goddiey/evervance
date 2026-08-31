<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/CorridorService.php';

header('Content-Type: text/html; charset=UTF-8');
$key = strtolower(trim((string) ($_GET['key'] ?? '')));

try {
    $corridor = CorridorService::findActive($key);
} catch (Throwable $exception) {
    http_response_code(503);
    echo '<div class="corridor-error">Corridor information is temporarily unavailable.</div>';
    exit;
}

if (!$corridor) {
    http_response_code(404);
    echo '<div class="corridor-error">Corridor details were not found.</div>';
    exit;
}

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<div class="corridor-detail">
    <div class="corridor-detail-head">
        <span>Active Corridor</span>
        <h3><?= $escape($corridor['route_name']) ?></h3>
        <p><?= $escape($corridor['origin_name']) ?> <b>→</b> <?= $escape($corridor['destination_name']) ?></p>
    </div>
    <p><?= $escape($corridor['coverage_description']) ?></p>
    <div class="corridor-disclaimer">
        <strong>Important:</strong> Final acceptance depends on cargo type, vehicle availability, legal requirements, route conditions, documentation and commercial agreement.
    </div>
    <a class="button orange" href="/?page=contact&amp;corridor=<?= rawurlencode($corridor['route_key']) ?>">Request Transport Quote for this Route</a>
</div>
