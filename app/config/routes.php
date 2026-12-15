<?php

use app\controllers\HomeController;
use app\controllers\UserController;
use app\controllers\PlatController;
use app\controllers\ClientsController;
use app\controllers\CommandeController;
use app\controllers\DashboardController;

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthenticatedMiddleware;
use app\middlewares\ManagerOrAdminMiddleware;

use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function(Router $router) {

    // ==================================
    // ROUTES PUBLIQUES
    // ==================================

    $router->get('/', [HomeController::class, 'index']);

    $router->get('/utilisateurs/inscription', [UserController::class, 'inscription']);
    $router->post('/utilisateurs/inscription', [UserController::class, 'store']);

    $router->get('/utilisateurs/login', [UserController::class, 'login']);
    $router->post('/login', [UserController::class, 'storeLogin']);

    $router->get('/plats', [PlatController::class, 'getAll']);
    $router->get('/plats/@id:[0-9]+', [PlatController::class, 'show']);


    // ==================================
    // ROUTES UTILISATEURS CONNECTÉS
    // ==================================

    $router->post('/logout', [UserController::class, 'logout']);
    $router->group('', function(Router $router) {


        // CLIENTS
    

        // COMMANDES
        $router->get('/commandes', [CommandeController::class, 'index']);
        $router->get('/commandes/@id:[0-9]+', [CommandeController::class, 'show']);

        $router->get('/commandes/en-attente', [CommandeController::class, 'enAttente']);
        $router->get('/commandes/mes-commandes', [CommandeController::class, 'getByUtilisateur']);

        $router->get('/commandes/creer', [CommandeController::class, 'create']);
        $router->post('/commandes', [CommandeController::class, 'store']);

        $router->post('/commandes/@id:[0-9]+/prendre', [CommandeController::class, 'prendre']);

        $router->get('/commandes/@id:[0-9]+/modifier', [CommandeController::class, 'modifier']);
        $router->post('/commandes/@id:[0-9]+/modifier', [CommandeController::class, 'update']);

        $router->post('/commandes/@id:[0-9]+/lignes', [CommandeController::class, 'addLine']);
        $router->post('/commandes/@id:[0-9]+/lignes/@lineId:[0-9]+/quantite', [CommandeController::class, 'updateLine']);
        $router->post('/commandes/@id:[0-9]+/lignes/@lineId:[0-9]+/supprimer', [CommandeController::class, 'deleteLine']);


        // ==================================
        // ROUTES GESTIONNAIRE / ADMIN
        // ==================================

        $router->group('', function(Router $router) {
    $router->get('/clients', [ClientsController::class, 'index']);
        $router->get('/clients/@id:[0-9]+', [ClientsController::class, 'show']);
        $router->get('/clients/creer', [ClientsController::class, 'create']);
        $router->post('/clients', [ClientsController::class, 'store']);
        $router->get('/clients/@id:[0-9]+/modifier', [ClientsController::class, 'edit']);
        $router->post('/clients/@id:[0-9]+/modifier', [ClientsController::class, 'update']);
            $router->post('/clients/@id:[0-9]+/supprimer', [ClientsController::class, 'delete']);

            $router->post('/commandes/@id:[0-9]+/annuler', [CommandeController::class, 'annuler']);
            $router->get('/dashboard',[DashboardController::class,'index']);

        }, [ManagerOrAdminMiddleware::class]);

    }, [AuthenticatedMiddleware::class]);

}, [SecurityHeadersMiddleware::class]);
