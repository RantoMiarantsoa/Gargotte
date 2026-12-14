<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Gargotte</title>

    <link rel="stylesheet" href="/assets/css/login.css">
</head>
<body>

    <main class="login-container">

        <div class="login-card">

            <div class="login-header">
                <div class="login-logo">G</div>
                <h1>Bienvenue chez Gargotte</h1>
                <p>Connectez-vous à votre espace</p>
            </div>

            <form action="/login" method="POST">

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                        required
                    >

                    <?php if (isset($errors['email'])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors['email']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Votre mot de passe"
                        required
                    >

                    <?php if (isset($errors['mot_de_passe'])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors['mot_de_passe']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="login-button">
                    Se connecter
                    <span>→</span>
                </button>

            </form>

            <div class="login-footer">
                <p>Vous n'avez pas encore de compte ?</p>
                <a href="/register">Créer un compte</a>
            </div>

            <div class="login-bottom">
                <span>GARGOTTE</span>
                <p>Votre restaurant, votre plaisir.</p>
            </div>

        </div>

    </main>

</body>
</html>
