
<h1>Créer un client</h1>

<form action="/clients" method="POST">

    <div>
        <label for="nom">Nom</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= htmlspecialchars($old['nom'] ?? '') ?>"
        >

        <?php if (isset($errors['nom'])): ?>
            <p><?= htmlspecialchars($errors['nom']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="telephone">Téléphone</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            value="<?= htmlspecialchars($old['telephone'] ?? '') ?>"
        >

        <?php if (isset($errors['telephone'])): ?>
            <p><?= htmlspecialchars($errors['telephone']) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit">Enregistrer</button>

    <a href="/clients">Annuler</a>

</form>
