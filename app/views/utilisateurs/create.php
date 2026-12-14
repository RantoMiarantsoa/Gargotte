<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — Gargotte</title>

    <link rel="stylesheet" href="/assets/css/login.css">
</head>
<body>

    <main class="login-container">

        <div class="login-card">

            <div class="login-header">
                <div class="login-logo">G</div>
                <h1>Créer un compte</h1>
                <p>Rejoignez l'univers Gargotte</p>
            </div>

            <form action="/utilisateurs/inscription" method="POST">

                <div class="form-group">
                    <label for="nom">Nom complet</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Votre nom complet"
                        value="<?= htmlspecialchars($old['nom'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        required
                    >

                    <?php if (isset($errors['nom'])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        required
                    >

                    <?php if (isset($errors['email'])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Choisissez un mot de passe"
                        required
                    >

                    <?php if (isset($errors['mot_de_passe'])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="login-button">
                    Créer mon compte
                    <span>→</span>
                </button>

            </form>

            <div class="login-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="/login">Se connecter</a>
            </div>

            <div class="login-bottom">
                <span>GARGOTTE</span>
                <p>Votre restaurant, votre plaisir.</p>
            </div>

        </div>

    </main>

</body>
</html>
