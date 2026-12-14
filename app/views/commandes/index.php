
<?php

$commandes = $commandes ?? [];
$tri = $tri ?? 'date_commande';
$ordre = $ordre ?? 'DESC';

$role = $_SESSION['utilisateur']['role'] ?? '';
$peutGerer = in_array($role, ['gestionnaire', 'administrateur'], true);

// Libellés des statuts
$libellesStatuts = [
    'en_attente' => 'En attente',
    'en_preparation' => 'En préparation',
    'prete' => 'Prête',
    'servie' => 'Servie',
    'payee' => 'Payée',
    'annulee' => 'Annulée',
];

// Initialisation des compteurs
$compteurs = [
    'en_attente' => 0,
    'en_preparation' => 0,
    'prete' => 0,
    'servie' => 0,
    'payee' => 0,
    'annulee' => 0,
];

// Comptage des commandes par statut
foreach ($commandes as $commande) {

    $statutCourant = $commande['statut'] ?? '';

    if (array_key_exists($statutCourant, $compteurs)) {
        $compteurs[$statutCourant]++;
    }
}

// Statistiques générales
$totalCommandes = count($commandes);

$commandesEnCours =
    $compteurs['en_attente'] +
    $compteurs['en_preparation'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes — Gargotte M'Lay</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
</head>

<body>

<div class="app-layout">

    <?php require __DIR__ . '/../partials/sidebar.php'; ?>

    <div class="main-area">

        <header class="topbar">

            <div class="topbar-title">

                <button
                    class="mobile-menu-button"
                    id="mobile-menu-button"
                    type="button"
                    aria-label="Ouvrir le menu">

                    <i class="bi bi-list" aria-hidden="true"></i>

                </button>

                <div>
                    <h1>Tableau des commandes</h1>
                    <p>Suivi des commandes et de leur état de préparation.</p>
                </div>

            </div>

            <a class="button button-primary" href="/commandes/creer">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Nouvelle commande
            </a>

        </header>

        <main class="page-content">

            <!-- Statistiques -->
            <section class="stats-grid" aria-label="Résumé des commandes">

                <article class="stat-card">
                    <span class="stat-label">Commandes affichées</span>
                    <strong class="stat-value"><?= $totalCommandes ?></strong>
                    <span class="stat-note">Total de la liste actuelle</span>
                </article>

                <article class="stat-card">
                    <span class="stat-label">Commandes en cours</span>
                    <strong class="stat-value"><?= $commandesEnCours ?></strong>
                    <span class="stat-note">En attente et en préparation</span>
                </article>

                <article class="stat-card">
                    <span class="stat-label">Commandes prêtes</span>
                    <strong class="stat-value stat-value-success">
                        <?= $compteurs['prete'] ?>
                    </strong>
                    <span class="stat-note">En attente de service ou retrait</span>
                </article>

            </section>

            <!-- Recherche et filtres -->
            <section class="toolbar" aria-label="Recherche et filtres">

                <div class="filter-list" role="group" aria-label="Filtrer par statut">

                    <button class="filter-chip is-active" type="button" data-status-filter="all">
                        Toutes <span><?= $totalCommandes ?></span>
                    </button>

                    <button class="filter-chip" type="button" data-status-filter="en_attente">
                        En attente <span><?= $compteurs['en_attente'] ?></span>
                    </button>

                    <button class="filter-chip" type="button" data-status-filter="en_preparation">
                        En préparation <span><?= $compteurs['en_preparation'] ?></span>
                    </button>

                    <button class="filter-chip" type="button" data-status-filter="prete">
                        Prêtes <span><?= $compteurs['prete'] ?></span>
                    </button>

                    <button class="filter-chip" type="button" data-status-filter="servie">
                        Servies <span><?= $compteurs['servie'] ?></span>
                    </button>

                </div>

                <label class="search-box">

                    <i class="bi bi-search" aria-hidden="true"></i>

                    <input
                        type="search"
                        id="commande-search"
                        placeholder="Rechercher par numéro, client, téléphone ou statut..."
                    >

                </label>

            </section>

            <!-- Tableau -->
            <section class="table-card">

                <div class="table-heading">

                    <div>
                        <h2>Liste des commandes</h2>
                        <p>Consulte et gère les commandes enregistrées.</p>
                    </div>

                    <form class="sort-form" action="/commandes" method="GET">

                        <label>
                            Trier par

                            <select name="tri">
                                <option value="date_commande" <?= $tri === 'date_commande' ? 'selected' : '' ?>>Date</option>
                                <option value="id" <?= $tri === 'id' ? 'selected' : '' ?>>Numéro</option>
                                <option value="nom_client" <?= $tri === 'nom_client' ? 'selected' : '' ?>>Client</option>
                                <option value="telephone" <?= $tri === 'telephone' ? 'selected' : '' ?>>Téléphone</option>
                                <option value="statut" <?= $tri === 'statut' ? 'selected' : '' ?>>Statut</option>
                            </select>
                        </label>

                        <label>
                            Ordre

                            <select name="ordre">
                                <option value="DESC" <?= $ordre === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                                <option value="ASC" <?= $ordre === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                            </select>
                        </label>

                        <button class="button button-light" type="submit">
                            <i class="bi bi-arrow-down-up" aria-hidden="true"></i>
                            Appliquer
                        </button>

                    </form>

                </div>

                <div class="table-scroll">

                    <table class="orders-table">

                        <thead>
                            <tr>
                                <th>N° commande</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody id="commandes-tbody">

                        <?php if (empty($commandes)): ?>

                            <tr>
                                <td colspan="6" class="empty-cell">
                                    Aucune commande trouvée.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($commandes as $commande): ?>

                                <?php

                                $id = (int) $commande['id'];

                                $statut = $commande['statut'] ?? '';

                                $statutLibelle =
                                    $libellesStatuts[$statut] ?? $statut;

                                // Texte utilisé par la recherche contextuelle
                                $texteRecherche = strtolower(
                                    $id . ' ' .
                                    ($commande['nom_client'] ?? '') . ' ' .
                                    ($commande['telephone'] ?? '') . ' ' .
                                    $statutLibelle
                                );

                                ?>

                                <tr
                                    class="commande-row"
                                    data-status="<?= htmlspecialchars($statut, ENT_QUOTES, 'UTF-8') ?>"
                                    data-search="<?= htmlspecialchars($texteRecherche, ENT_QUOTES, 'UTF-8') ?>"
                                >

                                    <td>
                                        <span class="order-number">
                                            #<?= $id ?>
                                        </span>
                                    </td>

                                    <td class="client-cell">
                                        <?= htmlspecialchars($commande['nom_client'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($commande['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="date-cell">
                                        <?= htmlspecialchars($commande['date_commande'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="status-badge status-<?= htmlspecialchars($statut, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($statutLibelle, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td class="actions-cell">

                                        <a
                                            class="button button-small button-light"
                                            href="/commandes/<?= $id ?>">

                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                            Détails

                                        </a>

                                        <?php if ($statut === 'en_attente' && empty($commande['id_utilisateur'])): ?>

                                            <form action="/commandes/<?= $id ?>/prendre" method="POST">

                                                <button
                                                    class="button button-small button-primary"
                                                    type="submit">

                                                    <i class="bi bi-hand-index-thumb" aria-hidden="true"></i>
                                                    Prendre

                                                </button>

                                            </form>

                                        <?php endif; ?>

                                        <?php if ($peutGerer && in_array($statut, ['en_attente', 'en_preparation'], true)): ?>

                                            <form
                                                action="/commandes/<?= $id ?>/annuler"
                                                method="POST"
                                                onsubmit="return confirm('Annuler cette commande ?');">

                                                <button
                                                    class="button button-small button-danger"
                                                    type="submit">

                                                    <i class="bi bi-x-circle" aria-hidden="true"></i>
                                                    Annuler

                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="empty-search" id="empty-search" hidden>

                    <i class="bi bi-search" aria-hidden="true"></i>

                    <strong>Aucune commande correspondante</strong>

                    <p>Modifie ta recherche ou sélectionne un autre statut.</p>

                </div>

            </section>

        </main>

    </div>

</div>

<script src="/assets/js/commandes.js" defer></script>

</body>
</html>
