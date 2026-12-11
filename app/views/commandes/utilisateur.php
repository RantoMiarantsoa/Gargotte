
<h1>Mes Commandes</h1>

<?php if (empty($commandes)): ?>

    <p>Aucune commande en attente.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>N° commande</th>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Date</th>
                <th>Plats commandés</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $idCommande = null;

            foreach ($commandes as $commande):

                if ($idCommande !== $commande['id']):
                    $idCommande = $commande['id'];
            ?>

                <tr>
                    <td>
                        <?= htmlspecialchars((string)$commande['id']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($commande['nom_client']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($commande['telephone']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($commande['date_commande']) ?>
                    </td>

                    <td>
                        <?php if ($commande['id_plat'] !== null): ?>
                            <?= htmlspecialchars($commande['nom_plat']) ?>
                            (<?= htmlspecialchars((string)$commande['quantite']) ?>)
                        <?php else: ?>
                            Aucun plat
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="/commandes/<?= $commande['id'] ?>">
                            Voir détails
                        </a>
                            <a href="/commandes/<?= (int) $commande['id'] ?>/modifier">
    Modifier
</a>
                    </td>
                </tr>

            <?php else: ?>

                <tr>
                    <td colspan="4"></td>

                    <td>
                        <?= htmlspecialchars($commande['nom_plat'] ?? '') ?>
                        (<?= htmlspecialchars((string)($commande['quantite'] ?? '')) ?>)
                    </td>

                    <td></td>
                </tr>

            <?php endif; ?>

            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
