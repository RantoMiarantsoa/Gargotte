<?php
namespace app\repository;

use PDO;

class UtilisateurRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Créer un utilisateur.
     * Retourne l'ID de l'utilisateur créé.
     */
    public function create(
        string $nom,
        string $email,
        string $motDePasseHash
    ): int {
        $sql = '
            INSERT INTO utilisateur (nom, email, mot_de_passe_hash)
            VALUES (:nom, :email, :mot_de_passe_hash)
        ';

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe_hash' => $motDePasseHash
        ]);

        return (int) $this->connection->lastInsertId();
    }

    /**
     * Rechercher un utilisateur par son email.
     */
    public function getByEmail(string $email): ?array
    {
        $sql = '
            SELECT id, nom, email, mot_de_passe_hash, role, actif
            FROM utilisateur
            WHERE email = :email
        ';

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            ':email' => $email
        ]);

        $utilisateur = $statement->fetch();

        return $utilisateur === false ? null : $utilisateur;
    }
}
