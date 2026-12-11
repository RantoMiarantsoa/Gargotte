<?php

declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;

class ManagerOrAdminMiddleware
{
	private Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	public function before(array $params): void
	{
		$role = $_SESSION['utilisateur']['role'] ?? null;
		if (!in_array($role, ['gestionnaire', 'administrateur'], true)) {
			$this->app->halt(403, 'Action réservée au gestionnaire ou à l’administrateur.');
		}
	}
}
