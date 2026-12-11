<?php 
namespace app\controllers;

use app\repository\CommandeRepository;
use flight\Engine;

class CommandeController
{
    private Engine $app;
    private CommandeRepository $commandeRepository;

    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->commandeRepository = new CommandeRepository($pdo);
    }

   public function index(): void
{
    $commandes = $this->commandeRepository->getAll();

    $this->app->render('commandes/index', [
        'commandes' => $commandes
    ]);
}

public function show(int $id):void{
    $commande = $this->commandeRepository->getById($id);
        if(empty($commande)){
            $this->app->response()->status(404);
            $this->app->render('404');
            return;
    }


    $this->app->render('commandes/show', [
        'commande' => $commande
    ]);

}
}
