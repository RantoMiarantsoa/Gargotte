
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gargotte</title>

    <link rel="stylesheet" href="/vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/gargotte.css">
    <link rel="stylesheet" href="/assets/css/dashboard.css">
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div class="brand-info">
                <h2>Gargotte</h2>
                <span>Gestion du restaurant</span>
            </div>
        </div>

        <nav class="sidebar-nav">

            <a href="/plats" class="sidebar-link">
                <i class="bi bi-grid"></i>
                <span>Menu & Plats</span>
            </a>

            <a href="/dashboard" class="sidebar-link active">
                <i class="bi bi-bar-chart-line"></i>
                <span>Tableau de bord</span>
            </a>

            <a href="/commandes" class="sidebar-link">
                <i class="bi bi-receipt"></i>
                <span>Commandes</span>
            </a>

            <a href="/clients" class="sidebar-link">
                <i class="bi bi-people"></i>
                <span>Clients</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-divider"></div>

            <a href="/profil" class="sidebar-link">
                <i class="bi bi-person-circle"></i>
                <span>Mon profil</span>
            </a>

            <form action="/logout" method="POST">
                <button type="submit" class="sidebar-link logout-link">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="dashboard-main">

        <!-- HEADER -->
        <header class="dashboard-header">

            <div class="header-left">
                <button type="button" class="mobile-menu-button" id="menuButton">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h1>Tableau de bord</h1>
                    <p>Vue d'ensemble de l'activité du restaurant</p>
                </div>
            </div>

            <div class="header-right">

                <div class="period-selector">
                    <button type="button" class="period-btn active">
                        Aujourd'hui
                    </button>

                    <button type="button" class="period-btn">
                        7 jours
                    </button>

                    <button type="button" class="period-btn">
                        Ce mois
                    </button>
                </div>

                <div class="header-date">
                    <i class="bi bi-calendar3"></i>
                    <span>Vue générale</span>
                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="dashboard-content">

            <!-- STATISTICS -->
            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-top">
                        <span>Commandes du jour</span>
                        <div class="stat-icon red">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>

                    <div class="stat-bottom">
                        <h2>08</h2>
                        <span class="stat-trend positive">
                            <i class="bi bi-arrow-up"></i>
                            +2 vs hier
                        </span>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span>Chiffre d'affaires</span>
                        <div class="stat-icon green">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>

                    <div class="stat-bottom">
                        <h2>248 500 Ar</h2>
                        <span class="stat-description">
                            Panier moyen : 31 062 Ar
                        </span>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span>Commandes en attente</span>
                        <div class="stat-icon orange">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>

                    <div class="stat-bottom">
                        <h2>02</h2>
                        <span class="stat-description">
                            2 en préparation
                        </span>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span>Plat le plus vendu</span>
                        <div class="stat-icon yellow">
                            <i class="bi bi-star"></i>
                        </div>
                    </div>

                    <div class="stat-bottom">
                        <h2 class="popular-dish">Romazava Royal</h2>
                        <span class="stat-description">
                            5 portions vendues
                        </span>
                    </div>
                </article>

            </section>

            <!-- CHARTS -->
            <section class="charts-grid">

         <article class="dashboard-card">

    <div class="card-header">
        <div>
            <h2>Chiffre d'affaires</h2>
            <p>Recettes de la journée</p>
        </div>

        <span class="chart-label red-label">
            <span></span>
            Aujourd'hui
        </span>
    </div>

    <div class="ca-total">
        <h3>
           <?= number_format($dash['ca'], 0, ',', ' ') ?> Ar
        </h3>
        <p>Chiffre d'affaires total du jour</p>
    </div>

    <div class="chart-container">
        <canvas
            id="revenueChart"
            role="img"
            aria-label="Évolution du chiffre d'affaires">
        </canvas>
    </div>

</article>

                <!-- CATEGORY CHART -->
                <article class="dashboard-card">

                    <div class="card-header">
                        <div>
                            <h2>Plats commandés par catégorie</h2>
                            <p>Nombre de portions commandées</p>
                        </div>

                        <span class="chart-label orange-label">
                            <span></span>
                            Portions
                        </span>
                    </div>

                    <div class="chart-container">

                        <svg viewBox="0 0 520 220"
                             class="bar-chart"
                             role="img"
                             aria-label="Plats commandés par catégorie">

                            <line x1="36" y1="24" x2="500" y2="24" class="grid-line"/>
                            <line x1="36" y1="74" x2="500" y2="74" class="grid-line"/>
                            <line x1="36" y1="124" x2="500" y2="124" class="grid-line"/>
                            <line x1="36" y1="174" x2="500" y2="174" class="grid-line"/>

                            <g class="axis-label">
                                <text x="28" y="28" text-anchor="end">12</text>
                                <text x="28" y="78" text-anchor="end">8</text>
                                <text x="28" y="128" text-anchor="end">4</text>
                                <text x="28" y="178" text-anchor="end">0</text>
                            </g>

                            <g class="bars">
                                <rect x="74" y="61" width="56" height="113" rx="4"/>
                                <text x="102" y="53">9</text>
                                <text x="102" y="198" class="bar-name">Mijotés</text>

                                <rect x="190" y="111" width="56" height="63" rx="4"/>
                                <text x="218" y="103">5</text>
                                <text x="218" y="198" class="bar-name">Grillades</text>

                                <rect x="306" y="136" width="56" height="38" rx="4"/>
                                <text x="334" y="128">3</text>
                                <text x="334" y="198" class="bar-name">Entrées</text>

                                <rect x="422" y="124" width="56" height="50" rx="4"/>
                                <text x="450" y="116">4</text>
                                <text x="450" y="198" class="bar-name">Boissons</text>
                            </g>

                        </svg>

                    </div>

                </article>

            </section>

            <!-- RECENT ORDERS -->
            <section class="dashboard-card orders-card">

                <div class="orders-header">

                    <div>
                        <h2>Dernières commandes</h2>
                        <p>Vue rapide des commandes récemment enregistrées</p>
                    </div>

                    <a href="/commandes" class="view-all-btn">
                        Voir toutes les commandes
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="dashboard-table">

                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Client / Table</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th class="text-right">Montant</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td class="order-number">#CMD-1048</td>
                                <td>Table 4 · Claire R.</td>
                                <td>12:30</td>
                                <td>
                                    <span class="status-badge pending">
                                        En attente
                                    </span>
                                </td>
                                <td class="amount">39 500 Ar</td>
                            </tr>

                            <tr>
                                <td class="order-number">#CMD-1047</td>
                                <td>À emporter · Mamy T.</td>
                                <td>12:15</td>
                                <td>
                                    <span class="status-badge pending">
                                        En attente
                                    </span>
                                </td>
                                <td class="amount">24 500 Ar</td>
                            </tr>

                            <tr>
                                <td class="order-number">#CMD-1046</td>
                                <td>Table 7 · Lucas M.</td>
                                <td>12:00</td>
                                <td>
                                    <span class="status-badge preparing">
                                        En préparation
                                    </span>
                                </td>
                                <td class="amount">44 500 Ar</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</div><script>
    const evolutionCA = <?= json_encode(
        $evolution
    ) ?>;
</script>
<script src="/assets/js/vendor/chart.umd.min.js"></script>
<script src="/assets/js/dashboard.js" defer></script>
</body>
</html>
