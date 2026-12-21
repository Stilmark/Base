<?php
// Registered handler returning a body with no status: must render
// the body with the default 500 status.

require __DIR__ . '/_bootstrap.php';

use Stilmark\Base\Router;

Router::setControllerErrorHandler(function (\Throwable $e): array {
    return ['body' => ['error' => 'Maintenance']];
});

Router::dispatch();
