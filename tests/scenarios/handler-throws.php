<?php
// Registered handler that itself throws: generic 500, original
// exception message must not leak.

require __DIR__ . '/_bootstrap.php';

use Stilmark\Base\Router;

Router::setControllerErrorHandler(function (\Throwable $e): array {
    throw new \RuntimeException('handler failure');
});

Router::dispatch();
