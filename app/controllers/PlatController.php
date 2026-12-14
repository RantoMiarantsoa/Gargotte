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

 public function getAll(): void
{
    $page = max(1, (int) ($_GET['page'] ?? 1));

    $limite = 10;

    $tri = $_GET['tri'] ?? 'nom';
    $ordre = $_GET['ordre'] ?? 'ASC';

    $totalPlats = $this->platRepo->countPlat();

    $totalPages = (int) ceil($totalPlats / $limite);
    $totalPages = max(1, $totalPages);

    $page = min($page, $totalPages);

    $debut = ($page - 1) * $limite;

    $plats = $this->platRepo->getPlat(
        $tri,
        $ordre,
        $limite,
        $debut
    );

    $this->app->render('plats/index', [
        'plats' => $plats,
        'page' => $page,
        'tri' => $tri,
        'ordre' => $ordre,
        'totalPages' => $totalPages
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