<?php

declare(strict_types=1);

namespace app\controllers;

use app\model\DasboardModel;
use flight\Engine;

class DashboardController
{
    private Engine $app;
    private DasboardModel $dashboard;


    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->dashboard = new DasboardModel($pdo);
    }

public function index(): void
{
    $dash = [
        'ca' => $this->dashboard->getChiffreAffairesJour(),
        'evolution' => $this->dashboard->getEvolutionChiffreAffaires()
    ];

    $this->app->render('dashboard/index', [
        'dash' => $dash,
        'evolution' => $dash['evolution']
    ]);
}
}