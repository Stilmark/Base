<?php
// Shared minimal bootstrap for Router error-handler scenarios.
// Avoids Env::load/Logger::init so bootstrap output cannot contaminate
// the JSON stdout the runner decodes.

define('ROOT', dirname(__DIR__));
require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Stilmark\Base\Env;
use Stilmark\Base\Router;

Env::set('CONTROLLER_NS', 'Stilmark\\Base\\Test\\Controllers\\');
Env::set('ROUTES_PATH', '/routes.php');
Env::set('ROUTES_CACHE_PATH', '/cache/routes.cache.php');
Env::set('CORS_ENABLED', 'false');

@unlink(ROOT . '/cache/routes.cache.php');

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/fail/explode';

// Render::json() exits; capture the HTTP status it set via shutdown.
register_shutdown_function(function () {
    echo "\nHTTP_STATUS:" . http_response_code();
});
