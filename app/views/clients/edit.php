
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un client</title>
</head>
<body>

    <h1>Modifier le client</h1>

    <?php if (!empty($erreurs)): ?>
        <?php foreach ($erreurs as $erreur): ?>
            <p style="color:red">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form
        action="/clients/<?= (int) $client['id'] ?>/modifier"
        method="POST"
    >
        <label for="nom">Nom</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= htmlspecialchars($client['nom']) ?>"
            required
        >

        <br><br>

        <label for="telephone">Téléphone</label>
        <input
            type="tel"
            id="telephone"
            name="telephone"
            value="<?= htmlspecialchars($client['telephone'] ?? '') ?>"
        >

        <br><br>

        <button type="submit">Enregistrer les modifications</button>
    </form>

</body>
</html>
