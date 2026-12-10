<?php

use app\controllers\ApiExampleController;
use app\controllers\ClientsController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeController;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function(Router $router) use ($app) {

    $router->get('/', [
        HomeController::class,
        'index'
    ]);

    $router->get('/clients', [
        ClientsController::class,
        'index'
    ]);

    $router->get('/clients/@id:[0-9]+', [
        ClientsController::class,
        'show'
    ]);

}, [SecurityHeadersMiddleware::class]);