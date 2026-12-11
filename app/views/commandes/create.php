<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer une commande</title>
</head>
<body>
    <main>
        <p><a href="/commandes">Retour à la liste des commandes</a></p>
        <h1>Créer une commande</h1>

        <?php if ($errors !== []): ?>
            <div role="alert">
                <p>La commande n'a pas été enregistrée. Corrigez les erreurs :</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($clients === []): ?>
            <p>Créez d'abord un client pour pouvoir enregistrer une commande.</p>
        <?php elseif ($plats === []): ?>
            <p>Aucun plat disponible pour le moment.</p>
        <?php else: ?>
            <form action="/commandes" method="POST">
                <div>
                    <label for="client_id">Client</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Choisir un client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= (int) $client['id_client'] ?>"
                                <?= (string) $old['client_id'] === (string) $client['id_client'] ? 'selected' : '' ?>>
                                <?= $escape($client['nom']) ?> — <?= $escape($client['telephone']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <fieldset>
                    <legend>Mode de commande</legend>
                    <label>
                        <input type="radio" name="mode" value="sur_place"
                            <?= $old['mode'] === 'sur_place' ? 'checked' : '' ?>>
                        Sur place
                    </label>
                    <label>
                        <input type="radio" name="mode" value="emporter"
                            <?= $old['mode'] === 'emporter' ? 'checked' : '' ?>>
                        À emporter
                    </label>
                </fieldset>

                <div>
                    <label for="numero_table">Numéro de table (sur place)</label>
                    <input type="number" id="numero_table" name="numero_table" min="1"
                        value="<?= $escape($old['numero_table']) ?>">
                </div>

                <div>
                    <label for="note">Note (facultative)</label>
                    <textarea id="note" name="note"><?= $escape($old['note']) ?></textarea>
                </div>

                <fieldset>
                    <legend>Plats et quantités</legend>
                    <?php foreach ($plats as $plat): ?>
                        <div>
                            <label for="plat-<?= (int) $plat['id'] ?>">
                                <?= $escape($plat['nom']) ?> —
                                <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
                            </label>
                            <input type="number"
                                id="plat-<?= (int) $plat['id'] ?>"
                                name="quantites[<?= (int) $plat['id'] ?>]"
                                min="0"
                                step="1"
                                value="<?= $escape($old['quantites'][$plat['id']] ?? '0') ?>">
                        </div>
                    <?php endforeach; ?>
                </fieldset>

                <button type="submit">Enregistrer la commande</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
