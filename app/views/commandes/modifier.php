
<h2>Modifier la commande n° <?= (int) $commande['id'] ?></h2>

<form action="/commandes/<?= (int) $commande['id'] ?>/modifier" method="POST">

    <h3>Informations générales</h3>

 

    <div>
        <label for="mode">Mode de commande</label>
        <select name="mode" id="mode" required>
            <option value="sur_place"
                <?= $commande['mode'] === 'sur_place' ? 'selected' : '' ?>>
                Sur place
            </option>

            <option value="emporter"
                <?= $commande['mode'] === 'emporter' ? 'selected' : '' ?>>
                À emporter
            </option>
        </select>
    </div>

    <div>
        <label for="numero_table">Numéro de table</label>
        <input
            type="number"
            name="numero_table"
            id="numero_table"
            min="1"
            value="<?= htmlspecialchars((string) ($commande['numero_table'] ?? '')) ?>"
        >
    </div>

    <div>
        <label for="note">Note</label>
        <textarea
            name="note"
            id="note"
        ><?= htmlspecialchars($commande['note'] ?? '') ?></textarea>
    </div>

    <hr>

    <h3>Détails de la commande</h3>

    <?php if (!empty($commande['lignes'])): ?>

        <?php foreach ($commande['lignes'] as $index => $ligne): ?>

            <div class="ligne-commande">

                <h4><?= htmlspecialchars($ligne['nom_plat']) ?></h4>

                <input
                    type="hidden"
                    name="lignes[<?= $index ?>][id_plat]"
                    value="<?= (int) $ligne['id_plat'] ?>"
                >

                <div>
                    <label>Quantité</label>
                    <input
                        type="number"
                        name="lignes[<?= $index ?>][quantite]"
                        value="<?= (int) $ligne['quantite'] ?>"
                        min="1"
                        required
                    >
                </div>

                <div>
                    <label>Prix unitaire</label>
                    <input
                        type="number"
                        name="lignes[<?= $index ?>][prix_unitaire]"
                        value="<?= (int) $ligne['prix_unitaire'] ?>"
                        min="0"
                        required
                    >
                </div>

            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun plat dans cette commande.</p>

    <?php endif; ?>

    <button type="submit">Enregistrer les modifications</button>

    <a href="/commandes/utilisateur">Annuler</a>

</form>
