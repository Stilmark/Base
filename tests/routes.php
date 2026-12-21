<?php
use FastRoute\RouteCollector;

/** @var RouteCollector $r */

// Public routes (no authentication required)
$r->addGroup('/list', function (RouteCollector $r) {
    $r->addRoute('GET', '/staticVars', 'ListController@staticVars');
});

$r->addGroup('/fail', function (RouteCollector $r) {
    $r->addRoute('GET', '/explode', 'FailController@explode');
});
