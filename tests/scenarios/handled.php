<?php
// Registered handler returning a valid ['status','body'] response —
// proves the handler controls both body and HTTP status.

require __DIR__ . '/_bootstrap.php';

use Stilmark\Base\Router;

Router::setControllerErrorHandler(function (\Throwable $e): array {
    return ['status' => 503, 'body' => ['error' => 'Internal Server Error']];
});

Router::dispatch();
