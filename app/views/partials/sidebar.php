<?php
$estClient = isset($_SESSION['client']);

$utilisateurConnecte = $_SESSION['utilisateur'] ?? [];

$nomUtilisateur = $estClient
    ? ($_SESSION['client']['nom'] ?? 'Client')
    : ($utilisateurConnecte['nom'] ?? 'Utilisateur');

$roleUtilisateur = $estClient
    ? 'client'
    : ($utilisateurConnecte['role'] ?? '');

$estGestionnaire = !$estClient && in_array(
    $roleUtilisateur,
    ['gestionnaire', 'administrateur'],
    true
);
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-top">

        <a class="brand" href="<?= $estClient ? '/plats' : ($estGestionnaire ? '/' : '/commandes') ?>">
            <span class="brand-icon">
                <i class="bi bi-shop" aria-hidden="true"></i>
            </span>

            <span class="brand-text">
                <strong>Gargotte M'Lay</strong>
                <small>Cuisine créole &amp; malgache</small>
            </span>
        </a>

        <nav class="sidebar-nav" aria-label="Navigation principale">

            <?php if ($estClient): ?>

                <span class="nav-heading">MON ESPACE</span>

                <a class="nav-link" href="/plats">
                    <i class="bi bi-journal-text" aria-hidden="true"></i>
                    <span>Menu &amp; Plats</span>
                </a>

                <a class="nav-link" href="/commandes/create">
                    <i class="bi bi-cart-plus" aria-hidden="true"></i>
                    <span>Passer une commande</span>
                </a>

            <?php else: ?>

                <span class="nav-heading">MENU PRINCIPAL</span>

                <?php if (!$estGestionnaire): ?>

                    <a class="nav-link" href="/dashboard">
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>
                        <span>Tableau de bord</span>
                    </a>

                <?php endif; ?>

                <a class="nav-link" href="/plats">
                    <i class="bi bi-journal-text" aria-hidden="true"></i>
                    <span>Menu &amp; Plats</span>
                </a>

                <a class="nav-link" href="/commandes">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>Commandes</span>
                </a>

                <?php if ($estGestionnaire): ?>

                    <a class="nav-link" href="/clients">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <span>Clients</span>
                    </a>

                    <span class="nav-heading">ADMINISTRATION</span>

                    <a class="nav-link" href="/utilisateurs">
                        <i class="bi bi-person-gear" aria-hidden="true"></i>
                        <span>Utilisateurs</span>
                    </a>

                <?php endif; ?>

            <?php endif; ?>

        </nav>

    </div>

    <div class="sidebar-bottom">

        <div class="sidebar-user">

            <span class="user-avatar">
                <i class="bi bi-person-circle" aria-hidden="true"></i>
            </span>

            <span class="user-infos">
                <strong>
                    <?= htmlspecialchars($nomUtilisateur) ?>
                </strong>

                <small>
                    <?= htmlspecialchars(ucfirst($roleUtilisateur)) ?>
                </small>
            </span>

        </div>

        <form action="/logout" method="POST">
            <button class="nav-link logout-link" type="submit">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                <span>Déconnexion</span>
            </button>
        </form>

    </div>

</aside>
