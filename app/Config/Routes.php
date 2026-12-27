<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HealthController::index');
$routes->get('health', 'HealthController::index');

$routes->group('api', static function (RouteCollection $routes): void {
    $routes->get('examples', 'ExampleController::index');
    $routes->post('examples', 'ExampleController::create');
    $routes->get('examples/(:segment)', 'ExampleController::show/$1');
    $routes->put('examples/(:segment)', 'ExampleController::update/$1');
    $routes->delete('examples/(:segment)', 'ExampleController::delete/$1');
});
