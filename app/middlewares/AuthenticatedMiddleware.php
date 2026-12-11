<?php

declare(strict_types=1);

namespace app\middlewares;

use app\repository\UtilisateurRepository;
use flight\Engine;

class AuthenticatedMiddleware
{
	private Engine $app;
	private UtilisateurRepository $utilisateurs;

	public function __construct(Engine $app)
	{
		$this->app = $app;
		$pdo = require __DIR__ . '/../connexion/db.php';
		$this->utilisateurs = new UtilisateurRepository($pdo);
	}

	public function before(array $params): void
	{
		$sessionUser = $_SESSION['utilisateur'] ?? null;
		$userId = is_array($sessionUser) && isset($sessionUser['id'])
			? filter_var($sessionUser['id'], FILTER_VALIDATE_INT)
			: false;

		if ($userId === false || $userId < 1) {
			$this->app->halt(401, 'Authentification requise.');
			return;
		}

		$user = $this->utilisateurs->getAccessById($userId);
		$roles = ['utilisateur', 'gestionnaire', 'administrateur'];

		if (
			$user === null
			|| (int) $user['actif'] !== 1
			|| !in_array($user['role'], $roles, true)
		) {
			unset($_SESSION['utilisateur']);
			$this->app->halt(401, 'Authentification requise.');
			return;
		}

		$_SESSION['utilisateur']['id'] = (int) $user['id'];
		$_SESSION['utilisateur']['role'] = $user['role'];
	}
}
