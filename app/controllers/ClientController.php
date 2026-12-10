<?php

namespace app\controllers;

use flight\Engine;
use app\models\ClientModel;

class ClientController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }
 public function index()
    {
        $this->app->render('clients/index');
    }
  
    public function create()
    {
        $this->app->render('clients/create', [
            'erreurs' => [],
            'ancien' => []
        ]);
    }

    // Enregistrer un nouveau client
    public function store()
    {
        global $pdo;

        $nom = trim($_POST['nom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        $erreurs = [];

        // Validation du nom
        if ($nom === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }

        // Validation du téléphone
        if (
            $telephone !== '' &&
            !preg_match('/^[0-9+\s().-]{6,20}$/', $telephone)
        ) {
            $erreurs[] = 'Le numéro de téléphone est invalide.';
        }

        // Si des erreurs existent, réafficher le formulaire
        if (!empty($erreurs)) {
            $this->app->render('clients/create', [
                'erreurs' => $erreurs,
                'ancien' => [
                    'nom' => $nom,
                    'telephone' => $telephone
                ]
            ]);

            return;
        }

        // Enregistrement du client
        $clientModel = new ClientModel($pdo);

        $idClient = $clientModel->create(
            $nom,
            $telephone !== '' ? $telephone : null
        );

        // Redirection vers le détail du client
       $this->app->redirect('/clients');
    }
    // Afficher le formulaire de modification
public function edit(int $id)
{
    global $pdo;

    $clientModel = new ClientModel($pdo);
    $client = $clientModel->getById($id);

    if (!$client) {
        $this->app->render('404');
        return;
    }

    $this->app->render('clients/edit', [
        'client' => $client,
        'erreurs' => []
    ]);
}

// Enregistrer les modifications
public function update(int $id)
{
    global $pdo;

    $clientModel = new ClientModel($pdo);
    $client = $clientModel->getById($id);

    if (!$client) {
        $this->app->render('404');
        return;
    }

    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    $erreurs = [];

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    if (
        $telephone !== '' &&
        !preg_match('/^[0-9+\s().-]{6,20}$/', $telephone)
    ) {
        $erreurs[] = 'Le numéro de téléphone est invalide.';
    }

    if (!empty($erreurs)) {
        $client['nom'] = $nom;
        $client['telephone'] = $telephone;

        $this->app->render('clients/edit', [
            'client' => $client,
            'erreurs' => $erreurs
        ]);

        return;
    }

    $clientModel->update(
        $id,
        $nom,
        $telephone !== '' ? $telephone : null
    );

    $this->app->redirect('/clients');
}
}
