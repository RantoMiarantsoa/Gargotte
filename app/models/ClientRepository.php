<?php

declare(strict_types=1);

namespace app\models;

use PDO;
use RuntimeException;

class ClientRepository
{
	private PDO $connection;

	public function __construct(?PDO $connection = null)
	{
		$projectRoot = dirname(__DIR__, 2);
		$databaseExists = true;
		if ($connection === null) {
			$databasePath = getenv('GARGOTTE_DB_PATH') ?: $projectRoot . '/database/gargote.sqlite';
			$databaseExists = file_exists($databasePath);
			$connection = new PDO('sqlite:' . $databasePath);
		}

		$this->connection = $connection;
		$this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

		if (!$databaseExists) {
			$schema = file_get_contents($projectRoot . '/database/schema.sql');
			if ($schema === false) {
				throw new RuntimeException('Unable to read the database schema.');
			}
			$this->connection->exec($schema);
		}
	}

	/**
	 * @return array{clients: array<int, array<string, mixed>>, page: int, pages: int, total: int, perPage: int}
	 */
	public function paginate(int $requestedPage, int $perPage = 10): array
	{
		$total = (int) $this->connection->query('SELECT COUNT(*) FROM clients')->fetchColumn();
		$pages = max(1, (int) ceil($total / $perPage));
		$page = min(max(1, $requestedPage), $pages);
		$offset = ($page - 1) * $perPage;

		$statement = $this->connection->prepare(
			'SELECT id_client, nom, telephone, date_creation
			FROM clients
			ORDER BY nom COLLATE NOCASE, id_client
			LIMIT :limit OFFSET :offset'
		);
		$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
		$statement->execute();

		return [
			'clients' => $statement->fetchAll(),
			'page' => $page,
			'pages' => $pages,
			'total' => $total,
			'perPage' => $perPage,
		];
	}

	/**
	 * @return array{client: array<string, mixed>, commandes: array<int, array<string, mixed>>}|null
	 */
	public function findWithCommandes(int $id): ?array
	{
		$clientStatement = $this->connection->prepare(
			'SELECT id_client, nom, telephone, date_creation
			FROM clients
			WHERE id_client = :id'
		);
		$clientStatement->execute(['id' => $id]);
		$client = $clientStatement->fetch();

		if ($client === false) {
			return null;
		}

		$commandesStatement = $this->connection->prepare(
			'SELECT id, mode, statut, num_table, date_creation
			FROM commandes
			WHERE id_client = :id
			ORDER BY date_creation DESC, id DESC'
		);
		$commandesStatement->execute(['id' => $id]);

		return [
			'client' => $client,
			'commandes' => $commandesStatement->fetchAll(),
		];
	}

public function create(string $nom, ?string $telephone): int
{
    $sql = "
        INSERT INTO client (nom, telephone)
        VALUES (:nom, :telephone)
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':telephone' => $telephone
    ]);

    return (int) $this->pdo->lastInsertId();
}
// Récupérer un client par son ID
public function getById(int $id)
{
    $sql = "
        SELECT id, nom, telephone
        FROM client
        WHERE id = :id
        AND supprime_le IS NULL
    ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}

// Modifier un client
public function update(int $id, string $nom, ?string $telephone): void
{
    $sql = "
        UPDATE client
        SET nom = :nom,
            telephone = :telephone
        WHERE id = :id
        AND supprime_le IS NULL
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':telephone' => $telephone
    ]);
}
}
