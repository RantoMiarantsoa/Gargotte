
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Client — Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/detail-clients.css">
</head>

<body>

    <main class="detail-client">

        <!-- EN-TÊTE -->
        <div class="client-header">

            <h1><?= htmlspecialchars($client['nom']) ?></h1>

            <a href="/clients" class="client-back">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste des clients
            </a>

        </div>

        <!-- INFORMATIONS DU CLIENT -->
        <section class="client-card">

            <h2>Informations du client</h2>

            <dl class="client-informations">

                <div class="client-info">
                    <dt>Identifiant</dt>
                    <dd><?= (int) $client['id_client'] ?></dd>
                </div>

                <div class="client-info">
                    <dt>Nom complet</dt>
                    <dd><?= htmlspecialchars($client['nom']) ?></dd>
                </div>

                <div class="client-info">
                    <dt>Téléphone</dt>
                    <dd><?= htmlspecialchars($client['telephone']) ?></dd>
                </div>

                <div class="client-info">
                    <dt>Date de création</dt>
                    <dd><?= htmlspecialchars($client['date_creation']) ?></dd>
                </div>

            </dl>

        </section>

        <!-- COMMANDES ASSOCIÉES -->
        <section class="client-card">

            <h2>Commandes associées</h2>

            <?php if ($commandes === []): ?>

                <div class="client-empty">
                    <i class="bi bi-receipt" style="font-size: 30px;"></i>
                    <p>Ce client n'a pas encore de commande.</p>
                </div>

            <?php else: ?>

                <div class="client-table-wrapper">

                    <table class="client-table">

                        <thead>
                            <tr>
                                <th scope="col">N°</th>
                                <th scope="col">Mode</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Table</th>
                                <th scope="col">Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($commandes as $commande): ?>

                                <?php
                                $statuts = [
                                    'en_attente' => 'status-attente',
                                    'en_preparation' => 'status-preparation',
                                    'prete' => 'status-prete',
                                    'servie' => 'status-servie',
                                    'payee' => 'status-payee',
                                    'annulee' => 'status-annulee'
                                ];

                                $classeStatut = $statuts[$commande['statut']] ?? '';
                                ?>

                                <tr>

                                    <td>
                                        #<?= (int) $commande['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($commande['mode']) ?>
                                    </td>

                                    <td>
                                        <span class="client-status <?= $classeStatut ?>">
                                            <?= htmlspecialchars($commande['statut']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= $commande['numero_table'] === null
                                            ? '—'
                                            : htmlspecialchars((string) $commande['numero_table']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($commande['date_commande']) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>
