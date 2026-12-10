<?php

namespace app\controllers;

use flight\Engine;
use app\models\PlatModel;

class PlatController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index()
    {
        global $pdo;

        $platModel = new PlatModel($pdo);

        $plats = $platModel->getAll();

        $this->app->render('plats/index', [
            'plats' => $plats
        ]);
    }
}
