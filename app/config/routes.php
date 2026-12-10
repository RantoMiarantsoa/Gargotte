<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\PlatController;
use app\controllers\ClientController;


/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/plats', [PlatController::class,'index']);
	$router->get('/clients/create', [ClientController::class,'create']);
	$router->get('/clients', [ClientController::class,'index']);

	$router->post('/clients', [ClientController::class,'store']);
	$router->get('/clients/@id/modifier', [
    ClientController::class, 'edit'
]);

$router->post('/clients/@id/modifier', [
    ClientController::class, 'update'
]);


	
}, [ SecurityHeadersMiddleware::class ]);