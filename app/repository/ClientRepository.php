<?php

declare(strict_types=1);

namespace app\repository;

use PDO;

class ClientRepository
{
	
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Récupérer les clients avec pagination.
     */
    public function paginate(int $requestedPage, int $perPage = 10): array
    {
        $total = (int) $this->connection
            ->query('SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL')
            ->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $requestedPage), $pages);
        $offset = ($page - 1) * $perPage;

        $sql = '
            SELECT id_client, nom, telephone, date_creation
            FROM clients
            WHERE supprime_le IS NULL
            ORDER BY nom COLLATE NOCASE, id_client
            LIMIT :limit OFFSET :offset
        ';

        $statement = $this->connection->prepare($sql);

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
     * Récupérer un client et ses commandes.
     */
    public function findWithCommandes(int $id): ?array
    {
        $sql = '
            SELECT id_client, nom, telephone, date_creation
            FROM clients
            WHERE id_client = :id
            AND supprime_le IS NULL
        ';

        $statement = $this->connection->prepare($sql);
        $statement->execute(['id' => $id]);

        $client = $statement->fetch();

        if ($client === false) {
            return null;
        }

        $sql = '
            SELECT id, mode, statut, numero_table,date_creation as date_commande
            FROM commandes
            WHERE id_client = :id
            AND supprime_le IS NULL
            ORDER BY date_commande DESC, id DESC
        ';

        $statement = $this->connection->prepare($sql);
        $statement->execute(['id' => $id]);

        return [
            'client' => $client,
            'commandes' => $statement->fetchAll(),
        ];
    }
 public function getIdByTelephone(string $telephone): ?int
    {
        $sql = '
            SELECT id_client
            FROM clients
            WHERE telephone = :telephone
            AND supprime_le IS NULL
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':telephone' => $telephone
        ]);

        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    /**
     * Créer un client.
     * Retourne l'ID du client créé.
     */
    public function create(string $nom, string $telephone): int
    {
        $sql = '
            INSERT INTO clients (nom, telephone)
            VALUES (:nom, :telephone)
        ';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':telephone' => $telephone
        ]);

        return (int) $this->connection->lastInsertId();
    }
    /**
     * Modifier un client.
     */
    public function update(
        int $id,
        string $nom,
        ?string $telephone
    ): bool {
        $sql = '
            UPDATE clients
            SET nom = :nom,
                telephone = :telephone
            WHERE id_client = :id
            AND supprime_le IS NULL
        ';

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            'id' => $id,
            'nom' => $nom,
            'telephone' => $telephone,
        ]);
    }/**
 * Récupérer un client par son identifiant.
 */
public function getById(int $id): ?array
{
    $sql = '
        SELECT id_client, nom, telephone, date_creation
        FROM clients
        WHERE id_client = :id
        AND supprime_le IS NULL
    ';

    $statement = $this->connection->prepare($sql);

    $statement->execute([
        ':id' => $id
    ]);

    $client = $statement->fetch();

    return $client === false ? null : $client;
}
/**
 * Supprimer un client (suppression logique).
 */
public function delete(int $id): bool
{
    $sql = '
        UPDATE clients
        SET supprime_le = CURRENT_TIMESTAMP
        WHERE id_client = :id
        AND supprime_le IS NULL
    ';

    $statement = $this->connection->prepare($sql);

    return $statement->execute([
        ':id' => $id
    ]);
}
}
