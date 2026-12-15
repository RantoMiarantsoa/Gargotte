
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Détail de la commande | Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/detail-commande.css">
</head>

<body>

    <main class="detail-commande">

        <div class="detail-header">
            <div>
                <h2>Détail de la commande</h2>
            </div>
        </div>

        <?php if (!empty($commande)): ?>

            <?php $first = $commande[0]; ?>

            <!-- INFORMATIONS DE LA COMMANDE -->
            <section class="detail-card">

                <h3>Informations de la commande</h3>

                <div class="detail-informations">

                    <div class="detail-info">
                        <strong>Numéro de commande</strong>
                        <span>#<?= (int) $first['id'] ?></span>
                    </div>

                    <div class="detail-info">
                        <strong>Date de commande</strong>
                        <span>
                            <?= htmlspecialchars(
                                $first['date_commande'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ) ?>
                        </span>
                    </div>

                </div>

            </section>

            <!-- INFORMATIONS DU CLIENT -->
            <section class="detail-card">

                <h3>Informations du client</h3>

                <div class="detail-informations">

                    <div class="detail-info">
                        <strong>Nom du client</strong>
                        <span>
                            <?= htmlspecialchars(
                                $first['nom_client'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ) ?>
                        </span>
                    </div>

                    <div class="detail-info">
                        <strong>Téléphone</strong>
                        <span>
                            <?= htmlspecialchars(
                                $first['telephone'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ) ?>
                        </span>
                    </div>

                </div>

            </section>

            <!-- PLATS COMMANDÉS -->
            <section class="detail-card">

                <h3>Plats commandés</h3>

                <div class="detail-table-wrapper">

                    <table class="detail-table">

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
                                            <?= htmlspecialchars(
                                                $ligne['nom_plat'],
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= (int) $ligne['quantite'] ?>
                                        </td>

                                        <td>
                                            <?= number_format(
                                                (float) $ligne['prix_unitaire'],
                                                0,
                                                ',',
                                                ' '
                                            ) ?> Ar
                                        </td>

                                        <td>
                                            <?= number_format(
                                                (float) $sousTotal,
                                                0,
                                                ',',
                                                ' '
                                            ) ?> Ar
                                        </td>

                                        <td>

                                            <!-- MODIFIER LA QUANTITÉ -->
                                            <form
                                                class="action-form"
                                                action="/commandes/<?= (int) $first['id'] ?>/lignes/<?= (int) $ligne['id_ligne'] ?>/quantite"
                                                method="POST">

                                                <input
                                                    type="number"
                                                    name="quantite"
                                                    min="1"
                                                    step="1"
                                                    value="<?= (int) $ligne['quantite'] ?>"
                                                    required>

                                                <button type="submit" class="btn-modifier">
                                                    Modifier
                                                </button>

                                            </form>

                                            <!-- SUPPRIMER LA LIGNE -->
                                            <form
                                                action="/commandes/<?= (int) $first['id'] ?>/lignes/<?= (int) $ligne['id_ligne'] ?>/supprimer"
                                                method="POST"
                                                onsubmit="return confirm('Supprimer cette ligne de commande ?');">

                                                <button type="submit" class="btn-supprimer">
                                                    <i class="bi bi-trash"></i>
                                                    Supprimer
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4">Total de la commande</th>

                                <th>
                                    <?= number_format(
                                        (float) $total,
                                        0,
                                        ',',
                                        ' '
                                    ) ?> Ar
                                </th>
                            </tr>
                        </tfoot>

                    </table>

                </div>

            </section>

            <!-- AJOUTER UN PLAT -->
            <?php if ($plats !== []): ?>

                <section class="detail-card">

                    <h3>Ajouter un plat</h3>

                    <form
                        class="add-plat-form"
                        action="/commandes/<?= (int) $first['id'] ?>/lignes"
                        method="POST">

                        <div class="form-group">

                            <label for="plat_id">Plat</label>

                            <select id="plat_id" name="plat_id" required>

                                <?php foreach ($plats as $plat): ?>

                                    <option value="<?= (int) $plat['id'] ?>">

                                        <?= htmlspecialchars(
                                            $plat['nom'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ) ?>

                                        —
                                        <?= number_format(
                                            (float) $plat['prix'],
                                            0,
                                            ',',
                                            ' '
                                        ) ?> Ar

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="nouvelle-quantite">Quantité</label>

                            <input
                                id="nouvelle-quantite"
                                type="number"
                                name="quantite"
                                min="1"
                                step="1"
                                value="1"
                                required>

                        </div>

                        <button type="submit" class="btn-ajouter">
                            <i class="bi bi-plus-lg"></i>
                            Ajouter à la commande
                        </button>

                    </form>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <section class="detail-card">
                <p>Commande introuvable.</p>
            </section>

        <?php endif; ?>

        <!-- RETOUR -->
        <a href="/commandes" class="btn-retour">
            <i class="bi bi-arrow-left"></i>
            Retour à la liste
        </a>

    </main>

</body>
</html>
