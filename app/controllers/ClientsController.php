<?php

declare(strict_types=1);

namespace app\controllers;

use app\repository\ClientRepository;
use flight\Engine;

class ClientsController
{
    private Engine $app;
    private ClientRepository $clients;


    public function __construct(Engine $app)
    {
        $this->app = $app;

        $pdo = require __DIR__ . '/../connexion/db.php';

        $this->clients = new ClientRepository($pdo);
    }

 


public function index(): void
{
    $request = $this->app->request();

    // Récupération de la page
    $pageInput = $request->query['page'] ?? 1;

    $page = is_scalar($pageInput)
        ? max(1, (int) $pageInput)
        : 1;

    // Récupération du tri
    $triInput = $request->query['tri'] ?? 'nom';

    $tri = is_string($triInput) ? $triInput : 'nom';

    // Récupération de l'ordre
    $ordreInput = $request->query['ordre'] ?? 'ASC';

    $ordre = is_string($ordreInput)
        ? strtoupper($ordreInput)
        : 'ASC';

    if (!in_array($ordre, ['ASC', 'DESC'], true)) {
        $ordre = 'ASC';
    }

    // Récupération des clients
    $data = $this->clients->paginate(
        $page,
        10,
        $tri,
        $ordre
    );

    $this->app->render('clients/index', $data + [
        'tri' => $tri,
        'ordre' => $ordre
    ]);
}

  
	
    public function show(string $id): void
    {
        $clientData = $this->clients->findWithCommandes((int) $id);

        if ($clientData === null) {
            $this->app->response()->status(404);
            $this->app->render('clients/not-found');
            return;
        }

        $this->app->render('clients/show', $clientData);
    }
	  public function create(): void
    {
        $this->app->render('clients/create', [
            'errors' => [],
            'old' => [
                'nom' => '',
                'telephone' => ''
            ]
        ]);
    }

   
    public function store(): void
    {
        $data = $this->app->request()->data;

        $nom = $data->nom ?? '';
        $telephone = $data->telephone ?? '';

        $nom = is_string($nom) ? trim($nom) : '';
        $telephone = is_string($telephone) ? trim($telephone) : '';

        $errors = [];

        // Validation du nom
        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        // Validation du téléphone
        if ($telephone === '') {
            $errors['telephone'] = 'Le téléphone est obligatoire.';
        } elseif (strlen($telephone) > 20) {
            $errors['telephone'] = 'Le téléphone ne doit pas dépasser 20 caractères.';
        } else {
            $idClient = $this->clients->getIdByTelephone($telephone);

            if ($idClient !== null) {
                $errors['telephone'] = 'Ce numéro appartient déjà au client n°' . $idClient . '.';
            }
        }

        
        if (!empty($errors)) {
            $this->app->response()->status(422);

            $this->app->render('clients/create', [
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'telephone' => $telephone
                ]
            ]);

            return;
        }

        $id = $this->clients->create($nom, $telephone);

     
        $this->app->redirect('/clients');
    }

	public function edit(string $id): void
{
    $client = $this->clients->getById((int) $id);

    if ($client === null) {
        $this->app->response()->status(404);
        $this->app->render('clients/not-found');
        return;
    }

    $this->app->render('clients/edit', [
        'client' => $client,
        'errors' => []
    ]);
}
public function update(string $id): void
{
    $data = $this->app->request()->data;

    $nom = $data->nom ?? '';
    $telephone = $data->telephone ?? '';

    if (is_string($nom)) {
        $nom = trim($nom);
    } else {
        $nom = '';
    }

    if (is_string($telephone)) {
        $telephone = trim($telephone);
    } else {
        $telephone = '';
    }

    $errors = [];

    if ($nom === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $errors['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
    }

    if ($telephone === '') {
        $errors['telephone'] = 'Le téléphone est obligatoire.';
    } elseif (strlen($telephone) > 20) {
        $errors['telephone'] = 'Le téléphone ne doit pas dépasser 20 caractères.';
    } else {
        $idClient = $this->clients->getIdByTelephone($telephone);

        if ($idClient !== null && $idClient !== (int) $id) {
            $errors['telephone'] = 'Ce numéro appartient déjà au client n°' . $idClient . '.';
        }
    }

    $client = $this->clients->getById((int) $id);

    if ($client === null) {
        $this->app->response()->status(404);
        $this->app->render('clients/not-found');
        return;
    }

    if (!empty($errors)) {
        $this->app->response()->status(422);

        $client['nom'] = $nom;
        $client['telephone'] = $telephone;

        $this->app->render('clients/edit', [
            'client' => $client,
            'errors' => $errors
        ]);

        return;
    }

    $this->clients->update((int) $id, $nom, $telephone);

    $this->app->redirect('/clients/' . $id);
}
public function delete(string $id): void
{
    $client = $this->clients->getById((int) $id);

    if ($client === null) {
        $this->app->response()->status(404);
        $this->app->render('clients/not-found');
        return;
    }

    $this->clients->delete((int) $id);

    $this->app->redirect('/clients');
}
}
