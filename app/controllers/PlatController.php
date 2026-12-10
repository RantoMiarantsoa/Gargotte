<?php


namespace app\controllers;

use app\repository\PlatRepository;
use flight\Engine;

class PlatController{
 private Engine $app;
    private PlatRepository $platRepo;

    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->platRepo = new PlatRepository($pdo);
    }

    function getAll():void{
        $plats = $this->platRepo->getPlat();
         $this->app->render('plats/index', [
            'plats' => $plats
        ]);
    }
    public function show(int $id): void
{
    $plat = $this->platRepo->getById($id);

    if ($plat === null) {
        $this->app->response()->status(404);
        $this->app->render('404');
        return;
    }

    $this->app->render('plats/show', [
        'plat' => $plat
    ]);
}
}