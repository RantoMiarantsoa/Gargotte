 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nos plats</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .plats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        .plat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .plat-card:hover {
            transform: translateY(-4px);
        }

        .plat-card h2 {
            margin-top: 0;
            color: #265c4b;
        }

        .categorie {
            color: #777;
            font-size: 14px;
        }

        .prix {
            font-size: 20px;
            font-weight: bold;
            margin: 15px 0;
        }

        .disponibilite {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .disponible {
            background: #dff5e8;
            color: #207344;
        }

        .indisponible {
            background: #ffe1e1;
            color: #a52a2a;
        }

        .vide {
            text-align: center;
            color: #777;
            grid-column: 1 / -1;
        }
        .btn-detail {
    display: inline-block;
    margin-top: 15px;
    padding: 9px 15px;
    background: #265c4b;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background 0.2s;
}

.btn-detail:hover {
    background: #0f3c2b;
}
    </style>
</head>

<body>

    <h1>Nos plats</h1>

    <div class="plats-container">

        <?php if (empty($plats)): ?>

            <p class="vide">Aucun plat disponible pour le moment.</p>

        <?php else: ?>

            <?php foreach ($plats as $plat): ?>

                <div class="plat-card">

                    <h2>
                        <?= htmlspecialchars($plat['nom']) ?>
                    </h2>

                    <p class="categorie">
                        <?= htmlspecialchars($plat['nom_categorie']) ?>
                    </p>

                    <p class="prix">
                        <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
                    </p>

                    <?php if ((int) $plat['disponible'] === 1): ?>
                        <span class="disponibilite disponible">
                            Disponible
                        </span>
                    <?php else: ?>
                        <span class="disponibilite indisponible">
                            Indisponible
                        </span>
                    <?php endif; ?>
<a href="/plats/<?= (int) $plat['id_plat'] ?>" class="btn-detail">
    Voir le détail
</a>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</body>
</html>