<?php
namespace app\repository;

use PDO;

class DashboardRepository{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }
  public function getChiffreAffairesJour(): int
    {
        $sql = "
            SELECT COALESCE(SUM(cl.quantite * cl.prix_unitaire), 0)
            FROM commandes c
            INNER JOIN commandes_ligne cl
                ON cl.id_commande = c.id
            WHERE date(c.date_commande, 'localtime') = date('now', 'localtime')
            AND c.statut = 'payee'
            AND c.supprime_le IS NULL
        ";

       
    $statement = $this->connection->prepare($sql);
    $statement->execute();

    return (int) $statement->fetchColumn();
    }

   public function getEvolutionChiffreAffaires(): array
{
    $sql = "
        SELECT date, total
        FROM vue_evolution_chiffre_affaires
        ORDER BY date ASC
    ";

    $statement = $this->connection->prepare($sql);
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
}