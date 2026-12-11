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
            cl.telephone,
            co.statut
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
public function getCommandeEnAttente(): array
{
    $sql = "
        SELECT *
        FROM vue_detail_commande
        WHERE statut = :statut
        ORDER BY date_commande ASC
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'statut' => 'en_attente'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function prendreCommande(int $id_commande, int $id_utilisateur): bool
{
    $sql = "
        UPDATE commandes
        SET
            id_utilisateur = :id_utilisateur,
            statut = 'en_preparation'
        WHERE id = :id_commande
          AND statut = 'en_attente'
          AND id_utilisateur IS NULL
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'id_utilisateur' => $id_utilisateur,
        'id_commande' => $id_commande
    ]);

    return $stmt->rowCount() === 1;
}

public function getCommandeByUtilisateur(int $id): array
{
    $sql = "
        SELECT *
        FROM vue_detail_commande
        WHERE id_utilisateur = :id_utilisateur
        ORDER BY date_commande DESC
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'id_utilisateur' => $id
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function modifierCommande(
    int $id_commande,
    int $id_utilisateur,
    ?int $numero_table,
    string $mode,
    ?string $note
): ?int {
    $sql = "
        UPDATE commandes
        SET
            numero_table = :numero_table,
            mode = :mode,
            note = :note
        WHERE id = :id_commande
          AND id_utilisateur = :id_utilisateur
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'numero_table' => $numero_table,
        'mode' => $mode,
        'note' => $note,
        'id_commande' => $id_commande,
        'id_utilisateur' => $id_utilisateur
    ]);

    return $stmt->rowCount() > 0 ? $id_commande : null;
}
public function modifierDetailsCommande(
    int $id_commande,
    array $lignes
): ?int {
    $sql = "
        UPDATE commandes_ligne
        SET
            quantite = :quantite,
            prix_unitaire = :prix_unitaire
        WHERE id_commande = :id_commande
          AND id_plat = :id_plat
    ";

    $stmt = $this->connection->prepare($sql);

    foreach ($lignes as $ligne) {
        $stmt->execute([
            'quantite' => $ligne['quantite'],
            'prix_unitaire' => $ligne['prix_unitaire'],
            'id_commande' => $id_commande,
            'id_plat' => $ligne['id_plat']
        ]);

        if ($stmt->rowCount() === 0) {
            return null;
        }
    }

    return $id_commande;
}

public function getCommandeById(int $id_commande, int $id_utilisateur): ?array
{
    $sql = "
        SELECT *
        FROM vue_detail_commande
        WHERE id = :id_commande
          AND id_utilisateur = :id_utilisateur
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'id_commande' => $id_commande,
        'id_utilisateur' => $id_utilisateur
    ]);

    $lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$lignes) {
        return null;
    }

    $commande = [
        'id' => $lignes[0]['id'],
        'date_commande' => $lignes[0]['date_commande'],
        'statut' => $lignes[0]['statut'],
        'id_utilisateur' => $lignes[0]['id_utilisateur'],
        'numero_table' => $lignes[0]['numero_table'],
        'mode' => $lignes[0]['mode'],
        'note' => $lignes[0]['note'],
        'id_client' => $lignes[0]['id_client'],
        'nom_client' => $lignes[0]['nom_client'],
        'telephone' => $lignes[0]['telephone'],
        'lignes' => []
    ];

    foreach ($lignes as $ligne) {
        if ($ligne['id_plat'] != null) {
            $commande['lignes'][] = [
                'id_plat' => $ligne['id_plat'],
                'nom_plat' => $ligne['nom_plat'],
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => $ligne['prix_unitaire']
            ];
        }
    }

    return $commande;
}
public function annulerCommande(int $id_commande): ?int
{
    $sql = "
        UPDATE commandes
        SET statut = 'annulee'
        WHERE id = :id_commande
          AND statut IN ('en_attente', 'en_preparation')
          AND supprime_le IS NULL
    ";

    $stmt = $this->connection->prepare($sql);

    $stmt->execute([
        'id_commande' => $id_commande
    ]);

    return $stmt->rowCount() === 1 ? $id_commande : null;
}
}