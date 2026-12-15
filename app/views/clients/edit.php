
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Modifier un client — Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/client-edit.css">
</head>

<body>

    <main class="modifier-client">

        <div class="modifier-client-header">
            <h1>Modifier un client</h1>
        </div>

        <section class="modifier-client-card">

            <form
                class="modifier-client-form"
                action="/clients/<?= (int) $client['id_client'] ?>/modifier"
                method="POST">

                <!-- NOM -->
                <div class="modifier-client-group">

                    <label for="nom">Nom</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="<?= htmlspecialchars($client['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        placeholder="Nom du client"
                        required
                    >

                    <?php if (isset($errors['nom'])): ?>
                        <p class="modifier-client-error">
                            <?= htmlspecialchars($errors['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                </div>

                <!-- TELEPHONE -->
                <div class="modifier-client-group">

                    <label for="telephone">Téléphone</label>

                    <input
                        type="text"
                        id="telephone"
                        name="telephone"
                        value="<?= htmlspecialchars($client['telephone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        placeholder="Numéro de téléphone"
                        required
                    >

                    <?php if (isset($errors['telephone'])): ?>
                        <p class="modifier-client-error">
                            <?= htmlspecialchars($errors['telephone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                </div>

                <!-- ACTIONS -->
                <div class="modifier-client-actions">

                    <button type="submit" class="btn-enregistrer">
                        <i class="bi bi-check-lg"></i>
                        Enregistrer les modifications
                    </button>

                    <a
                        href="/clients/<?= (int) $client['id_client'] ?>"
                        class="btn-annuler">
                        Annuler
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>
</html>
