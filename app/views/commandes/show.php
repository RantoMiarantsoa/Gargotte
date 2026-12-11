
<h2>Détail de la commande</h2>

<?php if (!empty($commande)): ?>

    <h3>Informations de la commande</h3>

    <p>
        <strong>Numéro :</strong>
        <?= (int) $commande[0]['id'] ?>
    </p>

    <p>
        <strong>Date :</strong>
        <?= htmlspecialchars($commande[0]['date_commande']) ?>
    </p>

    <h3>Informations du client</h3>

    <p>
        <strong>Nom :</strong>
        <?= htmlspecialchars($commande[0]['nom_client']) ?>
    </p>

    <p>
        <strong>Téléphone :</strong>
        <?= htmlspecialchars($commande[0]['telephone']) ?>
    </p>

    <h3>Plats commandés</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Plat</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>

        <tbody>
            <?php $total = 0; ?>

            <?php foreach ($commande as $ligne): ?>

                <?php if ($ligne['id_plat'] !== null): ?>

                    <?php
                    $sousTotal = $ligne['quantite'] * $ligne['prix_unitaire'];
                    $total += $sousTotal;
                    ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($ligne['nom_plat']) ?>
                        </td>

                        <td>
                            <?= (int) $ligne['quantite'] ?>
                        </td>

                        <td>
                            <?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar
                        </td>

                        <td>
                            <?= number_format((float) $sousTotal, 0, ',', ' ') ?> Ar
                        </td>
                    </tr>

                <?php endif; ?>

            <?php endforeach; ?>
        </tbody>

        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>
                    <?= number_format((float) $total, 0, ',', ' ') ?> Ar
                </th>
            </tr>
        </tfoot>
    </table>

<?php else: ?>

    <p>Commande introuvable.</p>

<?php endif; ?>

<br>

<a href="/commandes">Retour à la liste</a>
