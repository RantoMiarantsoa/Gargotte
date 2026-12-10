
<h1>Modifier un client</h1>

<form action="/clients/<?= (int) $client['id_client'] ?>/modifier" method="POST">

    <div>
        <label for="nom">Nom</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <?php if (isset($errors['nom'])): ?>
            <p><?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="telephone">Téléphone</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            value="<?= htmlspecialchars($client['telephone'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <?php if (isset($errors['telephone'])): ?>
            <p><?= htmlspecialchars($errors['telephone'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </div>

    <button type="submit">Enregistrer les modifications</button>

    <a href="/clients/<?= (int) $client['id_client'] ?>">Annuler</a>

</form>
