<?php
// Registered handler that itself throws: generic 500, original
// exception message must not leak.

require __DIR__ . '/_bootstrap.php';

Router::setControllerErrorHandler(function (\Throwable $e): array {
    throw new \RuntimeException('handler failure');
});

Router::dispatch();
