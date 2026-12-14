
<?php

$utilisateurConnecte = $_SESSION['utilisateur'] ?? [];
$nomUtilisateur = $utilisateurConnecte['nom'] ?? 'Utilisateur';
$roleUtilisateur = $utilisateurConnecte['role'] ?? '';

$estActif = static function (string $route): string {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return $uri === $route ? ' nav-link-active' : '';
};

$plats = $plats ?? [];
$tri = $tri ?? 'nom';
$ordre = $ordre ?? 'ASC';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Nos plats | Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/plat.css">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-top">

            <a href="/dashboard" class="brand">

                <span class="brand-icon">
                    <i class="bi bi-egg-fried"></i>
                </span>

                <span class="brand-text">
                    <strong>Gargotte</strong>
                    <small>Gestion de restaurant</small>
                </span>

            </a>

            <nav class="sidebar-nav">

                <p class="nav-heading">MENU PRINCIPAL</p>

                <a href="/dashboard" class="nav-link<?= $estActif('/dashboard') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Tableau de bord</span>
                </a>

                <a href="/plats" class="nav-link<?= $estActif('/plats') ?>">
                    <i class="bi bi-egg-fried"></i>
                    <span>Plats</span>
                </a>

                <a href="/commandes" class="nav-link<?= $estActif('/commandes') ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Commandes</span>
                </a>

                <a href="/clients" class="nav-link<?= $estActif('/clients') ?>">
                    <i class="bi bi-people"></i>
                    <span>Clients</span>
                </a>

                <?php if (in_array($roleUtilisateur, ['gestionnaire', 'administrateur'], true)): ?>

                    <p class="nav-heading">ADMINISTRATION</p>

                    <a href="/utilisateurs" class="nav-link<?= $estActif('/utilisateurs') ?>">
                        <i class="bi bi-person-gear"></i>
                        <span>Utilisateurs</span>
                    </a>

                <?php endif; ?>

            </nav>

        </div>

        <div class="sidebar-bottom">

            <div class="sidebar-user">

                <span class="user-avatar">
                    <i class="bi bi-person-circle"></i>
                </span>

                <div class="user-infos">
                    <strong>
                        <?= htmlspecialchars($nomUtilisateur, ENT_QUOTES, 'UTF-8') ?>
                    </strong>

                    <small>
                        <?= htmlspecialchars($roleUtilisateur, ENT_QUOTES, 'UTF-8') ?>
                    </small>
                </div>

            </div>

            <form action="/logout" method="POST">

                <button type="submit" class="nav-link logout-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Déconnexion</span>
                </button>

            </form>

        </div>

    </aside>


    <!-- CONTENU PRINCIPAL -->
    <main class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-title">

                <button
                    type="button"
                    class="mobile-menu-button"
                    id="menuButton"
                    aria-label="Ouvrir le menu">

                    <i class="bi bi-list"></i>

                </button>

                <div>
                    <h1>Nos plats</h1>
                    <p>Consultez et gérez les plats du restaurant.</p>
                </div>

            </div>

            <a href="/plats/create" class="button button-primary">
                <i class="bi bi-plus-lg"></i>
                <span>Ajouter un plat</span>
            </a>

        </header>


        <!-- PAGE CONTENT -->
        <section class="page-content">

            <!-- EN-TÊTE -->
            <div class="plats-intro">

                <div>
                    <h2>Catalogue des plats</h2>
                    <p>Retrouvez tous les plats proposés par votre restaurant.</p>
                </div>

                <div class="plats-count">

                    <i class="bi bi-grid"></i>

                    <span>
                        <?= count($plats) ?> plat(s) affiché(s)
                    </span>

                </div>

            </div>


            <!-- RECHERCHE ET TRI -->
            <div class="plats-toolbar">

                <!-- FORMULAIRE DE TRI -->
                <form method="GET" action="/plats" class="plats-filtres">

                    <div class="filtre-group">

                        <label for="tri">Trier par</label>

                        <select name="tri" id="tri">

                            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                                Nom
                            </option>

                            <option value="prix" <?= $tri === 'prix' ? 'selected' : '' ?>>
                                Prix
                            </option>

                            <option value="categorie" <?= $tri === 'categorie' ? 'selected' : '' ?>>
                                Catégorie
                            </option>

                            <option value="disponible" <?= $tri === 'disponible' ? 'selected' : '' ?>>
                                Disponibilité
                            </option>

                        </select>

                    </div>


                    <div class="filtre-group">

                        <label for="ordre">Ordre</label>

                        <select name="ordre" id="ordre">

                            <option value="ASC" <?= $ordre === 'ASC' ? 'selected' : '' ?>>
                                Croissant
                            </option>

                            <option value="DESC" <?= $ordre === 'DESC' ? 'selected' : '' ?>>
                                Décroissant
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="button button-primary">

                        <i class="bi bi-arrow-down-up"></i>
                        Trier

                    </button>

                </form>


                <!-- CHAMP DE RECHERCHE -->
                <label class="search-box">

                    <i class="bi bi-search" aria-hidden="true"></i>

                    <input
                        type="search"
                        id="plat-search"
                        placeholder="Rechercher un plat, une catégorie..."
                        autocomplete="off"
                    >

                </label>

            </div>


            <!-- LISTE DES PLATS -->
            <div class="plats-container" id="plats-container">

                <?php if (empty($plats)): ?>

                    <div class="plats-empty">

                        <i class="bi bi-egg-fried"></i>

                        <h3>Aucun plat trouvé</h3>

                        <p>
                            Aucun plat n'est disponible pour le moment.
                        </p>

                    </div>

                <?php else: ?>

                    <?php foreach ($plats as $plat): ?>

                        <?php

                        $disponibiliteRecherche = (int) $plat['disponible'] === 1
                            ? 'disponible'
                            : 'indisponible';

                        $texteRecherche =
                            ($plat['nom'] ?? '') . ' ' .
                            ($plat['nom_categorie'] ?? '') . ' ' .
                            ($plat['prix'] ?? '') . ' ' .
                            $disponibiliteRecherche;

                        ?>

                        <article
                            class="plat-card"
                            data-search="<?= htmlspecialchars($texteRecherche, ENT_QUOTES, 'UTF-8') ?>"
                        >

                            <div class="plat-card-top">

                                <span class="plat-icon">
                                    <i class="bi bi-egg-fried"></i>
                                </span>

                                <?php if ((int) $plat['disponible'] === 1): ?>

                                    <span class="disponibilite disponible">
                                        <i class="bi bi-check-circle"></i>
                                        Disponible
                                    </span>

                                <?php else: ?>

                                    <span class="disponibilite indisponible">
                                        <i class="bi bi-x-circle"></i>
                                        Indisponible
                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="plat-card-content">

                                <p class="categorie">
                                    <?= htmlspecialchars($plat['nom_categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <h3>
                                    <?= htmlspecialchars($plat['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p class="prix">

                                    <?= number_format((float) $plat['prix'], 0, ',', ' ') ?>

                                    <span>Ar</span>

                                </p>

                            </div>


                            <div class="plat-card-footer">

                                <a
                                    href="/plats/<?= (int) $plat['id_plat'] ?>"
                                    class="button button-light">

                                    Voir le détail

                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>


            <!-- MESSAGE AUCUN RÉSULTAT -->
            <div class="plats-empty" id="plat-search-empty" hidden>

                <i class="bi bi-search"></i>

                <h3>Aucun plat correspondant</h3>

                <p>
                    Essaie avec un autre nom, une catégorie ou un prix.
                </p>

            </div>


            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="plats-pagination">

                    <?php if ($page > 1): ?>

                        <a
                            href="?page=<?= $page - 1 ?>&tri=<?= urlencode($tri) ?>&ordre=<?= urlencode($ordre) ?>"
                            class="pagination-link">

                            <i class="bi bi-chevron-left"></i>
                            Précédent

                        </a>

                    <?php else: ?>

                        <span class="pagination-link disabled">
                            <i class="bi bi-chevron-left"></i>
                            Précédent
                        </span>

                    <?php endif; ?>


                    <span class="pagination-info">
                        Page <?= $page ?> / <?= $totalPages ?>
                    </span>


                    <?php if ($page < $totalPages): ?>

                        <a
                            href="?page=<?= $page + 1 ?>&tri=<?= urlencode($tri) ?>&ordre=<?= urlencode($ordre) ?>"
                            class="pagination-link">

                            Suivant
                            <i class="bi bi-chevron-right"></i>

                        </a>

                    <?php else: ?>

                        <span class="pagination-link disabled">
                            Suivant
                            <i class="bi bi-chevron-right"></i>
                        </span>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>


<!-- JAVASCRIPT -->
<script src="/assets/js/plats.js" defer></script>

</body>
</html>
