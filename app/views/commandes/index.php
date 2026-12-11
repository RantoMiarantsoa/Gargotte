 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des commandes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
            color: #333;
        }

        h1 {
            color: #265c4b;
            margin-bottom: 25px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #265c4b;
            color: white;
        }

        tr:hover {
            background: #f7faf8;
        }

        .btn-detail {
            display: inline-block;
            padding: 8px 13px;
            background: #265c4b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-detail:hover {
            background: #0f3c2b;
        }

        .vide {
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>

    <h1>Liste des commandes</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Date</th>
                    <th>Détail</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($commandes)): ?>

                    <tr>
                        <td colspan="5" class="vide">
                            Aucune commande enregistrée.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td>
                                <?= (int) $commande['id'] ?>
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
                                 <a href="/commandes/<?= (int) $commande['id'] ?>">
                        Voir le détail
                    </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>