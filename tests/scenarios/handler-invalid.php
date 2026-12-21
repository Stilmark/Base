<?php
// Registered handler returning an invalid response: generic 500,
// original exception message must not leak.

require __DIR__ . '/_bootstrap.php';

use Stilmark\Base\Router;

Router::setControllerErrorHandler(function (\Throwable $e) {
    return 'not a valid response';
});

Router::dispatch();
