<?php
namespace app\repository;

use PDO;

class PlatRepository{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }
public function getPlat(): array
{
    $sql = '
        SELECT
            p.id AS id_plat,
            p.nom,
            p.prix,
            c.libelle AS nom_categorie,
            p.disponible
        FROM plat AS p
        JOIN categorie AS c ON p.id_categorie = c.id
        WHERE p.supprime_le IS NULL
    ';

    $statement = $this->connection->prepare($sql);
    $statement->execute();

    return $statement->fetchAll();
}

public function getById(int $id): array|false
{
    $sql = '
        SELECT
            p.id AS id_plat,
            p.nom,
            p.prix,
            p.disponible,
            c.libelle AS nom_categorie,
            p.cree_le
        FROM plat AS p
        JOIN categorie AS c ON p.id_categorie = c.id
        WHERE p.id = :id
        AND p.supprime_le IS NULL
    ';

    $statement = $this->connection->prepare($sql);
    $statement->execute([
        ':id' => $id
    ]);

    return $statement->fetch();
}
}