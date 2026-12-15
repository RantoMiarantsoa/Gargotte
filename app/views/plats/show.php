
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Détail du plat | Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/detail-plat.css">
</head>

<body>

    <main class="plat-detail-page">

        <section class="plat-detail">

            <h1>
                <?= htmlspecialchars($plat['nom']) ?>
            </h1>

            <p class="categorie">
                <i class="bi bi-tag"></i>
                Catégorie :
                <?= htmlspecialchars($plat['nom_categorie']) ?>
            </p>

            <p class="prix">
                Prix :
                <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
            </p>

            <p class="date">
                <strong>Date de création :</strong>
                <?= htmlspecialchars($plat['cree_le']) ?>
            </p>

            <hr>

            <?php if ((int) $plat['disponible'] === 1): ?>

                <span class="disponibilite disponible">
                    <i class="bi bi-check-circle-fill"></i>
                    Disponible
                </span>

            <?php else: ?>

                <span class="disponibilite indisponible">
                    <i class="bi bi-x-circle-fill"></i>
                    Indisponible
                </span>

            <?php endif; ?>

            <br>

            <a href="/plats" class="retour">
                <i class="bi bi-arrow-left"></i>
                Retour aux plats
            </a>

        </section>

    </main>

</body>
</html>
