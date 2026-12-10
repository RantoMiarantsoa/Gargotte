
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Gargotte</title>
</head>
<body>

    <main>
        <h1>Connexion</h1>

        <form action="/login" method="POST">

            <div>
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                    required
                >

                <?php if (isset($errors['email'])): ?>
                    <p><?= htmlspecialchars($errors['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required
                >

                <?php if (isset($errors['mot_de_passe'])): ?>
                    <p><?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Se connecter</button>

        </form>
    </main>

</body>
</html>
