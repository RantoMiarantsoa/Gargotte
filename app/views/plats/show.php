 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail du plat</title>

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

        .plat-detail {
            max-width: 500px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #265c4b;
            margin-top: 0;
        }

        .categorie {
            color: #777;
        }

        .prix {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }

        .disponibilite {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .disponible {
            background: #dff5e8;
            color: #207344;
        }

        .indisponible {
            background: #ffe1e1;
            color: #a52a2a;
        }

        .retour {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 15px;
            background: #265c4b;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .retour:hover {
            background: #0f3c2b;
        }
    </style>
</head>

<body>

    <div class="plat-detail">

        <h1>
            <?= htmlspecialchars($plat['nom']) ?>
        </h1>

        <p class="categorie">
            Catégorie :
            <?= htmlspecialchars($plat['nom_categorie']) ?>
        </p>

        <p class="prix">
          Prix:  <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
        </p>
<p class="date">
         Date creation:   <?= htmlspecialchars($plat['cree_le']) ?>

</p>
        <?php if ((int) $plat['disponible'] === 1): ?>
            <span class="disponibilite disponible">Disponible</span>
        <?php else: ?>
            <span class="disponibilite indisponible">Indisponible</span>
        <?php endif; ?>

        <br>

        <a href="/plats" class="retour">Retour aux plats</a>

    </div>

</body>
</html>