<?php

use app\controllers\ApiExampleController;
use app\controllers\ClientsController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeController;
use app\controllers\UserController;
use app\controllers\PlatController;
use app\controllers\CommandeController;

use app\middlewares\AuthenticatedMiddleware;
use app\middlewares\ManagerOrAdminMiddleware;


/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function(Router $router) use ($app) {

    $router->get('/', [
        HomeController::class,
        'index'
    ]);

    $router->get('/utilisateurs/inscription', [UserController::class, 'inscription']);
    $router->post('/utilisateurs/inscription', [UserController::class, 'store']);
    $router->get('/utilisateurs/login', [UserController::class, 'login']);
    $router->post('/login', [UserController::class, 'storeLogin']);
$router->get('/plats', [PlatController::class, 'getAll']);
        $router->get('/plats/@id:[0-9]+', [PlatController::class, 'show']);


    $router->group('', function(Router $router) {
        $router->get('/clients', [ClientsController::class, 'index']);
        $router->get('/clients/@id:[0-9]+', [ClientsController::class, 'show']);
        $router->get('/clients/creer', [ClientsController::class, 'create']);
        $router->post('/clients', [ClientsController::class, 'store']);
        $router->get('/clients/@id:[0-9]+/modifier', [ClientsController::class, 'edit']);
        $router->post('/clients/@id:[0-9]+/modifier', [ClientsController::class, 'update']);

        $router->group('', function(Router $router) {
            $router->post('/clients/@id:[0-9]+/supprimer', [ClientsController::class, 'delete']);
			$router->post('/commandes/@id/annuler', [CommandeController::class,'annuler']);
        }, [ManagerOrAdminMiddleware::class]);

	$router->get('/commandes/@id:[0-9]+', [CommandeController::class,'show']);
	$router->get('/commandes', [CommandeController::class,'index']);
<<<<<<< HEAD
    $router->get('/commandes/en-attente', [CommandeController::class, 'enAttente']);
	$router->post('/commandes/@id/prendre', [CommandeController::class, 'prendre']);
	$router->get('/commandes/mes-commandes', [CommandeController::class,'getByUtilisateur']);

$router->get('/commandes/@id/modifier', [CommandeController::class,'modifier']);

$router->post('/commandes/@id/modifier', [CommandeController::class,'update']);
=======
	$router->get('/commandes/creer', [CommandeController::class, 'create']);
	$router->post('/commandes', [CommandeController::class, 'store']);
	$router->post('/commandes/@id:[0-9]+/lignes', [CommandeController::class, 'addLine']);
	$router->post('/commandes/@id:[0-9]+/lignes/@lineId:[0-9]+/quantite', [CommandeController::class, 'updateLine']);
	$router->post('/commandes/@id:[0-9]+/lignes/@lineId:[0-9]+/supprimer', [CommandeController::class, 'deleteLine']);
    
>>>>>>> 156d7f5 (Etape2 jusqu'a total de la commande recalcule a chaque modification des lignes)
        $router->post('/logout', [UserController::class, 'logout']);
    }, [AuthenticatedMiddleware::class]);
}, [SecurityHeadersMiddleware::class]);