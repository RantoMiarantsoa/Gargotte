
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des plats - Gargotte</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f4;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #265C4B;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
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
            background: #f1f5f2;
            color: #265C4B;
        }

        .disponible {
            color: #15803d;
            font-weight: bold;
        }

        .indisponible {
            color: #dc2626;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Liste des plats</h1>
    <p>Consultez et gérez les plats du restaurant.</p>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom du plat</th>
                    <th>Catégorie</th>
                    <th>Prix (Ar)</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($plats)): ?>

                    <?php foreach ($plats as $plat): ?>

                        <tr>
                            <td><?= htmlspecialchars($plat['id']) ?></td>

                            <td><?= htmlspecialchars($plat['nom']) ?></td>

                            <td><?= htmlspecialchars($plat['categorie']) ?></td>

                            <td>
                                <?= number_format($plat['prix'], 0, ',', ' ') ?> Ar
                            </td>

                            <td>
                                <?php if ($plat['disponible'] == 1): ?>
                                    <span class="disponible">Disponible</span>
                                <?php else: ?>
                                    <span class="indisponible">Indisponible</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty">
                            Aucun plat enregistré.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
