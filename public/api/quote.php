<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/QuoteService.php';

try {
    $payload = $_POST;
    $result = QuoteService::create($payload);

    if (isset($_SERVER['HTTP_HX_REQUEST']) && $_SERVER['HTTP_HX_REQUEST'] === 'true') {
        echo '<div class="quote-success">Thanks, your request has been received. Reference: #EV' . (int) $result['id'] . '</div>';
        return;
    }

    header('Location: /?page=contact');
    exit;
} catch (Throwable $e) {
    if (isset($_SERVER['HTTP_HX_REQUEST']) && $_SERVER['HTTP_HX_REQUEST'] === 'true') {
        echo '<div class="quote-error">Unable to process request: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
        return;
    }

    http_response_code(500);
    echo 'Unable to process request.';
}
