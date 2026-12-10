<?php

use app\controllers\ApiExampleController;
use app\controllers\ClientsController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeController;
use app\controllers\UserController;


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
// Afficher le formulaire de création
$router->get('/clients/creer', [
    ClientsController::class,
    'create'
]);

// Traiter la création
$router->post('/clients', [
    ClientsController::class,
    'store'
]);
$router->get('/clients/@id:[0-9]+/modifier', [
    ClientsController::class,
    'edit'
]);

$router->post('/clients/@id:[0-9]+/modifier', [
    ClientsController::class,
    'update'
]);
$router->post('/clients/@id:[0-9]+/supprimer', [
    ClientsController::class,
    'delete'
]);
$router->get('/utilisateurs/inscription', [
    UserController::class,
    'inscription'
]);

$router->post('/utilisateurs/inscription', [
    UserController::class,
    'store'
]);
$router->get('/utilisateurs/login', [
    UserController::class,
    'login'
]);
$router->post('/login', [
    UserController::class,
    'storeLogin'
]);
}, [SecurityHeadersMiddleware::class]);