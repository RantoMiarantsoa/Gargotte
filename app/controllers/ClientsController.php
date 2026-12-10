<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ClientRepository;
use flight\Engine;

class ClientsController
{
	private Engine $app;
	private ClientRepository $clients;

	public function __construct(Engine $app)
	{
		$this->app = $app;
		$this->clients = new ClientRepository();
	}

	public function index(): void
	{
		$pageInput = $this->app->request()->query['page'] ?? 1;
		$validatedPage = is_scalar($pageInput) ? filter_var($pageInput, FILTER_VALIDATE_INT) : false;
		$page = $validatedPage === false ? 1 : max(1, $validatedPage);
		$data = $this->clients->paginate($page);

		$this->app->render('clients/index', $data);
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
}
