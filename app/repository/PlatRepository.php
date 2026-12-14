<?php
namespace app\repository;

use PDO;

class PlatRepository{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }
public function getPlat(
    string $tri = 'nom',
    string $ordre = 'ASC',
    int $limite = 10,
    int $debut = 0
): array {

    $colonnesAutorisees = [
        'nom' => 'p.nom',
        'prix' => 'p.prix',
        'categorie' => 'c.libelle',
        'disponible' => 'p.disponible'
    ];

    if (!isset($colonnesAutorisees[$tri])) {
        $tri = 'nom';
    }

    $ordre = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';

    $colonne = $colonnesAutorisees[$tri];

    $sql = "
        SELECT
            p.id AS id_plat,
            p.nom,
            p.prix,
            c.libelle AS nom_categorie,
            p.disponible
        FROM plat AS p
        JOIN categorie AS c ON p.id_categorie = c.id
        WHERE p.supprime_le IS NULL
        ORDER BY $colonne $ordre
        LIMIT :limite OFFSET :debut
    ";

    $statement = $this->connection->prepare($sql);

    $statement->bindValue(':limite', $limite, PDO::PARAM_INT);
    $statement->bindValue(':debut', $debut, PDO::PARAM_INT);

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
public function countPlat(): int
{
    $sql = "
        SELECT COUNT(*)
        FROM plat
        WHERE supprime_le IS NULL
    ";

    $statement = $this->connection->prepare($sql);
    $statement->execute();

    return (int) $statement->fetchColumn();
}
}