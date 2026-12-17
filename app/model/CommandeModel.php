<?php
namespace app\model;

use PDO;

class CommandeModel{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }
public static function valider(array $data): array
{
    $erreurs = [];

    // Vérification du client
    if (empty($data['client'])) {
        $erreurs['client'] = 'obligatoire';
    }

    // Vérification du montant
    if (
        !isset($data['montant']) ||
        !is_numeric($data['montant']) ||
        (int) $data['montant'] != $data['montant'] ||
        $data['montant'] < 0
    ) {
        $erreurs['montant'] = 'entier positif attendu';
    }

    // Vérification du statut
    $statutsAutorises = [
        'en_attente',
        'en_preparation',
        'prete',
        'servie',
        'payee',
        'annulee'
    ];

    if (
        !isset($data['statut']) ||
        !in_array($data['statut'], $statutsAutorises, true)
    ) {
        $erreurs['statut'] = 'statut invalide';
    }

    
    if (
        empty($data['date_cmd']) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_cmd'])
    ) {
        $erreurs['date_cmd'] = 'date au format AAAA-MM-JJ attendue';
    } else {
        $date = DateTime::createFromFormat('!Y-m-d', $data['date_cmd']);

        if (!$date || $date->format('Y-m-d') !== $data['date_cmd']) {
            $erreurs['date_cmd'] = 'date invalide';
        }
    }

    return $erreurs;
}
public function lister(): array
{
  $sql = "SELECT
            co.id,
            co.date_commande,
            cl.id_client,
            cl.nom AS nom_client,
            cl.telephone,
            co.statut,
            co.id_utilisateur
        FROM commandes AS co
        JOIN clients AS cl ON co.id_client = cl.id_client
        WHERE co.supprime_le IS NULL
        ORDER BY co.id DESC
    ";

    $requete = $this->connection->query($sql);

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

 public function trouver(int $id): ?array
{
    $sql = 'SELECT * FROM commandes WHERE id = :id';

    $requete = $this->connection->prepare($sql);
    $requete->execute([
        'id' => $id
    ]);

    $commande = $requete->fetch(PDO::FETCH_ASSOC);

    return $commande ?: null;
}

public function creer(array $data): int
{
    $sql = 'INSERT INTO commandes (
                numero_table,
                id_client,
                id_utilisateur,
                mode,
                statut,
                note
            ) VALUES (
                :numero_table,
                :id_client,
                :id_utilisateur,
                :mode,
                :statut,
                :note
            )';

    $requete = $this->connection->prepare($sql);

    $requete->execute([
        'numero_table' => $data['numero_table'] ?? null,
        'id_client' => $data['id_client'],
        'id_utilisateur' => $data['id_utilisateur'] ?? null,
        'mode' => $data['mode'] ?? 'sur_place',
        'statut' => $data['statut'] ?? 'en_attente',
        'note' => $data['note'] ?? null
    ]);

    return (int) $this->connection->lastInsertId();
}
public function modifier(int $id, array $data): bool
{
    $sql = 'UPDATE commandes SET
                numero_table = :numero_table,
                id_client = :id_client,
                id_utilisateur = :id_utilisateur,
                mode = :mode,
                statut = :statut,
                note = :note
            WHERE id = :id';

    $requete = $this->connection->prepare($sql);

    $requete->execute([
        'numero_table' => $data['numero_table'] ?? null,
        'id_client' => $data['id_client'],
        'id_utilisateur' => $data['id_utilisateur'] ?? null,
        'mode' => $data['mode'],
        'statut' => $data['statut'],
        'note' => $data['note'] ?? null,
        'id' => $id
    ]);

    return $requete->rowCount() > 0;
}

   public function supprimer(int $id): bool
{
    $sql = 'DELETE FROM commandes WHERE id = :id';

    $requete = $this->connection->prepare($sql);

    $requete->execute([
        'id' => $id
    ]);

    return $requete->rowCount() > 0;
}

  public function getAll(
    string $tri = 'date_commande',
    string $ordre = 'DESC'
): array {

   
    $colonnesAutorisees = [
        'id' => 'co.id',
        'nom_client' => 'cl.nom COLLATE NOCASE',
        'telephone' => 'cl.telephone',
        'date_commande' => 'co.date_commande',
        'statut' => 'co.statut'
    ];

 
    if (!isset($colonnesAutorisees[$tri])) {
        $tri = 'date_commande';
    }

    // Vérifier le sens du tri
    $ordre = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';

    $colonne = $colonnesAutorisees[$tri];

    $sql = "
        SELECT
            co.id,
            co.date_commande,
            cl.id_client,
            cl.nom AS nom_client,
            cl.telephone,
            co.statut,
            co.id_utilisateur
        FROM commandes AS co
        JOIN clients AS cl ON co.id_client = cl.id_client
        ORDER BY $colonne $ordre, co.id DESC
    ";

    $statement = $this->connection->prepare($sql);
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

    public function getClientsForCreation(): array
    {
        $statement = $this->connection->query(
            'SELECT id_client, nom, telephone
            FROM clients
            WHERE supprime_le IS NULL
            ORDER BY nom COLLATE NOCASE, id_client'
        );

        return $statement->fetchAll();
    }

    public function getPlatsForCreation(): array
    {
        $statement = $this->connection->query(
            'SELECT id, nom, prix
            FROM plat
            WHERE disponible = 1 AND supprime_le IS NULL
            ORDER BY nom COLLATE NOCASE, id'
        );

        return $statement->fetchAll();
    }

    public function orderExists(int $orderId): bool
    {
        $statement = $this->connection->prepare(
            'SELECT 1 FROM commandes WHERE id = :id AND supprime_le IS NULL'
        );
        $statement->execute([':id' => $orderId]);

        return $statement->fetchColumn() !== false;
    }

    public function canUserModifyOrder(int $orderId, int $userId, string $role): bool
    {
        if (in_array($role, ['gestionnaire', 'administrateur'], true)) {
            return $this->orderExists($orderId);
        }

        $statement = $this->connection->prepare(
            'SELECT 1 FROM commandes
            WHERE id = :id AND id_utilisateur = :user_id AND supprime_le IS NULL'
        );
        $statement->execute([
            ':id' => $orderId,
            ':user_id' => $userId,
        ]);

        return $statement->fetchColumn() !== false;
    }

    public function addLine(int $orderId, int $platId, int $quantity): void
    {
        $this->connection->beginTransaction();

        try {
            if (!$this->orderExists($orderId)) {
                throw new \InvalidArgumentException('Commande introuvable.');
            }

            $platStatement = $this->connection->prepare(
                'SELECT prix FROM plat
                WHERE id = :id AND disponible = 1 AND supprime_le IS NULL'
            );
            $platStatement->execute([':id' => $platId]);
            $price = $platStatement->fetchColumn();
            if ($price === false) {
                throw new \InvalidArgumentException('Le plat sélectionné est indisponible.');
            }

            $lineStatement = $this->connection->prepare(
                'INSERT INTO commandes_ligne
                    (id_commande, id_plat, quantite, prix_unitaire)
                VALUES
                    (:order_id, :plat_id, :quantity, :price)'
            );
            $lineStatement->execute([
                ':order_id' => $orderId,
                ':plat_id' => $platId,
                ':quantity' => $quantity,
                ':price' => (int) $price,
            ]);

            $this->connection->commit();
        } catch (\Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $exception;
        }
    }

    public function updateLineQuantity(int $orderId, int $lineId, int $quantity): bool
    {
        $existsStatement = $this->connection->prepare(
            'SELECT 1 FROM commandes_ligne
            WHERE id = :line_id AND id_commande = :order_id'
        );
        $existsStatement->execute([
            ':line_id' => $lineId,
            ':order_id' => $orderId,
        ]);
        if ($existsStatement->fetchColumn() === false) {
            return false;
        }

        $updateStatement = $this->connection->prepare(
            'UPDATE commandes_ligne
            SET quantite = :quantity
            WHERE id = :line_id AND id_commande = :order_id'
        );
        $updateStatement->execute([
            ':quantity' => $quantity,
            ':line_id' => $lineId,
            ':order_id' => $orderId,
        ]);

        return true;
    }

    public function deleteLine(int $orderId, int $lineId): bool
    {
        $statement = $this->connection->prepare(
            'DELETE FROM commandes_ligne
            WHERE id = :line_id AND id_commande = :order_id'
        );
        $statement->execute([
            ':line_id' => $lineId,
            ':order_id' => $orderId,
        ]);

        return $statement->rowCount() > 0;
    }

    /**
     * Crée une commande et toutes ses lignes atomiquement.
     *
     * @param array<int, array{id_plat: int, quantite: int}> $lignes
     */
    public function createWithLines(
        int $clientId,
        int $userId,
        string $mode,
        ?int $numeroTable,
        ?string $note,
        array $lignes
    ): int {
        if ($lignes === []) {
            throw new \InvalidArgumentException('Ajoutez au moins un plat à la commande.');
        }

        $this->connection->beginTransaction();

        try {
            $clientStatement = $this->connection->prepare(
                'SELECT 1 FROM clients WHERE id_client = :id AND supprime_le IS NULL'
            );
            $clientStatement->execute([':id' => $clientId]);
            if ($clientStatement->fetchColumn() === false) {
                throw new \InvalidArgumentException('Le client sélectionné est introuvable.');
            }

            $commandeStatement = $this->connection->prepare(
                'INSERT INTO commandes
                    (id_client, id_utilisateur, mode, statut, numero_table, note)
                VALUES
                    (:id_client, :id_utilisateur, :mode, :statut, :numero_table, :note)'
            );
            $commandeStatement->execute([
                ':id_client' => $clientId,
                ':id_utilisateur' => $userId,
                ':mode' => $mode,
                ':statut' => 'en_attente',
                ':numero_table' => $numeroTable,
                ':note' => $note,
            ]);
            $commandeId = (int) $this->connection->lastInsertId();

            $platStatement = $this->connection->prepare(
                'SELECT prix FROM plat
                WHERE id = :id AND disponible = 1 AND supprime_le IS NULL'
            );
            $ligneStatement = $this->connection->prepare(
                'INSERT INTO commandes_ligne
                    (id_commande, id_plat, quantite, prix_unitaire)
                VALUES
                    (:id_commande, :id_plat, :quantite, :prix_unitaire)'
            );

            foreach ($lignes as $ligne) {
                $platStatement->execute([':id' => $ligne['id_plat']]);
                $prix = $platStatement->fetchColumn();
                if ($prix === false) {
                    throw new \InvalidArgumentException('Un des plats sélectionnés est indisponible.');
                }

                $ligneStatement->execute([
                    ':id_commande' => $commandeId,
                    ':id_plat' => $ligne['id_plat'],
                    ':quantite' => $ligne['quantite'],
                    ':prix_unitaire' => (int) $prix,
                ]);
            }

            $this->connection->commit();
            return $commandeId;
        } catch (\Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $exception;
        }
    }

 public function getById(int $id): array
{
    $sql = '
        SELECT
            co.id,
            co.date_commande,
            cl.id_client,
            cl.nom AS nom_client,
            cl.telephone,
            l.id AS id_ligne,
            l.id_plat,
            p.nom AS nom_plat,
            l.quantite,
            l.prix_unitaire
        FROM commandes AS co
        JOIN clients AS cl ON cl.id_client = co.id_client
        LEFT JOIN commandes_ligne AS l ON l.id_commande = co.id
        LEFT JOIN plat AS p ON p.id = l.id_plat
        WHERE co.id = :id AND co.supprime_le IS NULL
        ORDER BY l.id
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