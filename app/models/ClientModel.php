<?php

namespace app\models;

class ClientModel
{
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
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
