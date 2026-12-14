
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clients | Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/clients.css">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <?php require __DIR__ . '/../partials/sidebar.php'; ?>

    <!-- CONTENU PRINCIPAL -->
    <main class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-title">

                <button type="button" class="mobile-menu-button" id="menuButton">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h1>Gestion des clients</h1>
                    <p>Consultez et gérez les clients du restaurant.</p>
                </div>

            </div>

            <div class="clients-total">
                <i class="bi bi-people"></i>
                <span><?= (int) $total ?> client(s)</span>
            </div>

        </header>

        <!-- CONTENU -->
        <section class="page-content">

            <!-- INTRODUCTION -->
            <div class="clients-intro">

                <div>
                    <h2>Liste des clients</h2>
                    <p>Retrouvez les informations de vos clients enregistrés.</p>
                </div>

            </div>

            <!-- FILTRES -->
            <div class="clients-toolbar">

                <form method="GET" action="/clients" class="clients-filtres">

                    <div class="filtre-group">
                        <label for="tri">Trier par</label>

                        <select name="tri" id="tri">
                            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                                Nom
                            </option>

                            <option value="telephone" <?= $tri === 'telephone' ? 'selected' : '' ?>>
                                Téléphone
                            </option>

                            <option value="date_creation" <?= $tri === 'date_creation' ? 'selected' : '' ?>>
                                Date de création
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

            </div>

            <!-- TABLEAU DES CLIENTS -->
            <div class="clients-card">

                <div class="clients-card-header">
                    <div>
                        <h3>Vos clients</h3>
                        <p>Informations générales des clients enregistrés.</p>
                    </div>

                    <span class="clients-badge">
                        <?= (int) $total ?> résultat(s)
                    </span>
                </div>

                <?php if ($total === 0): ?>

                    <div class="clients-empty">
                        <span class="empty-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <h3>Aucun client trouvé</h3>

                        <p>
                            Aucun client n'est enregistré pour le moment.
                        </p>
                    </div>

                <?php else: ?>

                    <div class="clients-table-wrapper">

                        <table class="clients-table">

                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Téléphone</th>
                                    <th>Date de création</th>
                                    <th>Détail</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($clients as $client): ?>

                                    <tr>

                                        <td>
                                            <div class="client-name">
                                                <span class="client-avatar">
                                                    <i class="bi bi-person"></i>
                                                </span>

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $client['nom'],
                                                        ENT_QUOTES | ENT_SUBSTITUTE,
                                                        'UTF-8'
                                                    ) ?>
                                                </strong>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="client-phone">
                                                <i class="bi bi-telephone"></i>

                                                <?= htmlspecialchars(
                                                    $client['telephone'],
                                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                                    'UTF-8'
                                                ) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="client-date">
                                                <?= htmlspecialchars(
                                                    $client['date_creation'],
                                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                                    'UTF-8'
                                                ) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a
                                                href="/clients/<?= (int) $client['id_client'] ?>"
                                                class="client-detail-link"
                                            >
                                                Voir la fiche
                                                <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </td>

                                        <td>
                                            <div class="client-actions">

                                                <a
                                                    href="/clients/<?= (int) $client['id_client'] ?>/modifier"
                                                    class="action-button edit-action"
                                                    title="Modifier"
                                                    aria-label="Modifier le client"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form
                                                    action="/clients/<?= (int) $client['id_client'] ?>/supprimer"
                                                    method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');"
                                                >
                                                    <button
                                                        type="submit"
                                                        class="action-button delete-action"
                                                        title="Supprimer"
                                                        aria-label="Supprimer le client"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->
                    <?php if ($pages > 1): ?>

                        <div class="clients-pagination">

                            <?php if ($page > 1): ?>

                                <a
                                    href="/clients?page=<?= $page - 1 ?>&tri=<?= urlencode($tri) ?>&ordre=<?= urlencode($ordre) ?>"
                                    class="pagination-link"
                                >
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
                                Page <?= (int) $page ?> sur <?= (int) $pages ?>
                            </span>

                            <?php if ($page < $pages): ?>

                                <a
                                    href="/clients?page=<?= $page + 1 ?>&tri=<?= urlencode($tri) ?>&ordre=<?= urlencode($ordre) ?>"
                                    class="pagination-link"
                                >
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

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

<script>
    const menuButton = document.getElementById('menuButton');
    const sidebar = document.getElementById('sidebar');

    menuButton?.addEventListener('click', () => {
        sidebar.classList.toggle('is-open');
    });
</script>

</body>
</html>
