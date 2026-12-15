
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Créer une commande — Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/commande.css">
</head>

<body>

    <main class="creer-commande">

        <!-- EN-TÊTE -->
        <div class="commande-header">

            <h1>Créer une commande</h1>

            <a href="/commandes" class="btn-retour">
                <i class="bi bi-arrow-left"></i>
                Retour aux commandes
            </a>

        </div>

        <!-- ERREURS -->
        <?php if ($errors !== []): ?>

            <div class="commande-errors" role="alert">

                <p>La commande n'a pas été enregistrée. Corrigez les erreurs :</p>

                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li>
                            <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>

        <?php if ($clients === []): ?>

            <div class="commande-card">
                <p class="commande-empty">
                    <i class="bi bi-person-plus"></i>
                    Créez d'abord un client pour pouvoir enregistrer une commande.
                </p>
            </div>

        <?php elseif ($plats === []): ?>

            <div class="commande-card">
                <p class="commande-empty">
                    <i class="bi bi-exclamation-circle"></i>
                    Aucun plat disponible pour le moment.
                </p>
            </div>

        <?php else: ?>

            <form action="/commandes" method="POST" class="commande-form">

                <!-- INFORMATIONS GENERALES -->
                <section class="commande-card">

                    <h2>Informations générales</h2>

                    <div class="commande-group">

                        <label for="client_id">Client</label>

                        <select id="client_id" name="client_id" required>

                            <option value="">Choisir un client</option>

                            <?php foreach ($clients as $client): ?>

                                <option
                                    value="<?= (int) $client['id_client'] ?>"
                                    <?= (string) $old['client_id'] === (string) $client['id_client'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($client['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                    —
                                    <?= htmlspecialchars($client['telephone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </section>

                <!-- MODE DE COMMANDE -->
                <section class="commande-card">

                    <h2>Mode de commande</h2>

                    <div class="mode-options">

                        <label class="mode-option">
                            <input
                                type="radio"
                                name="mode"
                                value="sur_place"
                                <?= $old['mode'] === 'sur_place' ? 'checked' : '' ?>
                                required>
                            <i class="bi bi-shop"></i>
                            Sur place
                        </label>

                        <label class="mode-option">
                            <input
                                type="radio"
                                name="mode"
                                value="emporter"
                                <?= $old['mode'] === 'emporter' ? 'checked' : '' ?>>
                            <i class="bi bi-bag"></i>
                            À emporter
                        </label>

                    </div>

                    <div class="commande-group" style="margin-top: 20px;">

                        <label for="numero_table">Numéro de table (sur place)</label>

                        <input
                            type="number"
                            id="numero_table"
                            name="numero_table"
                            min="1"
                            value="<?= htmlspecialchars((string) $old['numero_table'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                            placeholder="Exemple : 5">

                    </div>

                </section>

                <!-- NOTE -->
                <section class="commande-card">

                    <h2>Note complémentaire</h2>

                    <div class="commande-group">

                        <label for="note">Note (facultative)</label>

                        <textarea
                            id="note"
                            name="note"
                            placeholder="Ajouter une précision sur la commande..."><?= htmlspecialchars($old['note'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>

                    </div>

                </section>

                <!-- PLATS -->
                <section class="commande-card">

                    <h2>Plats et quantités</h2>

                    <fieldset class="commande-fieldset">

                        <legend>Sélectionner les plats</legend>

                        <div class="plats-grid">

                            <?php foreach ($plats as $plat): ?>

                                <div class="plat-item">

                                    <div class="plat-item-info">

                                        <label for="plat-<?= (int) $plat['id'] ?>">
                                            <?= htmlspecialchars($plat['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                        </label>

                                        <span>
                                            <?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar
                                        </span>

                                    </div>

                                    <input
                                        type="number"
                                        id="plat-<?= (int) $plat['id'] ?>"
                                        name="quantites[<?= (int) $plat['id'] ?>]"
                                        min="0"
                                        step="1"
                                        value="<?= htmlspecialchars((string) ($old['quantites'][$plat['id']] ?? '0'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                        aria-label="Quantité de <?= htmlspecialchars($plat['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </fieldset>

                </section>

                <!-- ENREGISTRER -->
                <button type="submit" class="btn-enregistrer">
                    <i class="bi bi-check-lg"></i>
                    Enregistrer la commande
                </button>

            </form>

        <?php endif; ?>

    </main>

</body>
</html>
