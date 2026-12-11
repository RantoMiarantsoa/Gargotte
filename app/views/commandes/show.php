
<h2>Détail de la commande</h2>

<?php if (!empty($commande)): ?>
    <?php $first = $commande[0]; ?>

    <h3>Informations de la commande</h3>

    <p>
        <strong>Numéro :</strong>
        <?= (int) $first['id'] ?>
    </p>

    <p>
        <strong>Date :</strong>
        <?= htmlspecialchars($first['date_commande'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>

    <h3>Informations du client</h3>

    <p>
        <strong>Nom :</strong>
        <?= htmlspecialchars($first['nom_client'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>

    <p>
        <strong>Téléphone :</strong>
        <?= htmlspecialchars($first['telephone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>

    <h3>Plats commandés</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Plat</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
                <th>Actions</th>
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
                            <?= htmlspecialchars($ligne['nom_plat'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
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
                        <td>
                            <form action="/commandes/<?= (int) $first['id'] ?>/lignes/<?= (int) $ligne['id_ligne'] ?>/quantite" method="POST">
                                <label for="quantite-<?= (int) $ligne['id_ligne'] ?>">Nouvelle quantité</label>
                                <input id="quantite-<?= (int) $ligne['id_ligne'] ?>" type="number" name="quantite" min="1" step="1" value="<?= (int) $ligne['quantite'] ?>" required>
                                <button type="submit">Modifier</button>
                            </form>
                            <form action="/commandes/<?= (int) $first['id'] ?>/lignes/<?= (int) $ligne['id_ligne'] ?>/supprimer" method="POST" onsubmit="return confirm('Supprimer cette ligne de commande ?');">
                                <button type="submit">Supprimer la ligne</button>
                            </form>
                        </td>
                    </tr>

                <?php endif; ?>

            <?php endforeach; ?>
        </tbody>

        <tfoot>
            <tr>
                <th colspan="4">Total</th>
                <th>
                    <?= number_format((float) $total, 0, ',', ' ') ?> Ar
                </th>
            </tr>
        </tfoot>
    </table>

    <?php if ($plats !== []): ?>
        <h3>Ajouter un plat</h3>
        <form action="/commandes/<?= (int) $first['id'] ?>/lignes" method="POST">
            <label for="plat_id">Plat</label>
            <select id="plat_id" name="plat_id" required>
                <?php foreach ($plats as $plat): ?>
                    <option value="<?= (int) $plat['id'] ?>">
                        <?= htmlspecialchars($plat['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        — <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="nouvelle-quantite">Quantité</label>
            <input id="nouvelle-quantite" type="number" name="quantite" min="1" step="1" value="1" required>
            <button type="submit">Ajouter à la commande</button>
        </form>
    <?php endif; ?>

<?php else: ?>

    <p>Commande introuvable.</p>

<?php endif; ?>

<br>

<a href="/commandes">Retour à la liste</a>
