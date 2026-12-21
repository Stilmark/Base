<?php
// No handler registered: historical default must be preserved
// (raw 'Server Error' + exception message).

require __DIR__ . '/_bootstrap.php';

use Stilmark\Base\Router;

Router::dispatch();
