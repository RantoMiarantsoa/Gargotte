<?php
namespace app\repository;

use PDO;

class CommandeRepository{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function getAll():array{
        $sql = '
         SELECT
            co.id,
            co.date_commande,
            cl.id_client,
            cl.nom AS nom_client,
            cl.telephone
        FROM commandes AS co
        JOIN clients AS cl ON co.id_client = cl.id_client
        ORDER BY co.date_commande DESC
        ';

        $statement = $this->connection->prepare($sql);
        $statement->execute();

        return $statement->fetchAll();
    }

 public function getById(int $id): array
{
    $sql = '
        SELECT *
        FROM vue_detail_commande
        WHERE id = :id
    ';

    $statement = $this->connection->prepare($sql);

    $statement->execute([
        ':id' => $id
    ]);

    return $statement->fetchAll();
}
}