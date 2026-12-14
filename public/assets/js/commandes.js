
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('[data-status-filter]');
    const searchInput = document.getElementById('commande-search');
    const rows = document.querySelectorAll('.commande-row');
    const emptySearch = document.getElementById('empty-search');

    const menuButton = document.getElementById('mobile-menu-button');
    const sidebar = document.getElementById('sidebar');

    let activeStatus = 'all';
    let searchTimeout = null;

    // Normaliser le texte pour faciliter la recherche
    function normaliserTexte(texte) {
        return texte
            .toLocaleLowerCase('fr')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    // Recherche et filtrage des commandes
    function filterOrders() {

        const query = normaliserTexte(searchInput?.value || '');
        let visibleCount = 0;

        rows.forEach(function (row) {

            const status = row.dataset.status || '';
            const searchText = normaliserTexte(row.dataset.search || '');

            const statusMatches =
                activeStatus === 'all' || status === activeStatus;

            const searchMatches =
                !query || searchText.includes(query);

            const visible = statusMatches && searchMatches;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }

        });

        // Afficher le message si aucun résultat
        if (emptySearch) {
            emptySearch.hidden = visibleCount > 0 || rows.length === 0;
        }

    }

    // Filtres par statut
    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            activeStatus = button.dataset.statusFilter || 'all';

            filterButtons.forEach(function (item) {

                const active = item === button;

                item.classList.toggle('is-active', active);

                item.setAttribute(
                    'aria-pressed',
                    active ? 'true' : 'false'
                );

            });

            filterOrders();

        });

    });

    // Recherche contextuelle avec debounce de 500 ms
    searchInput?.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            filterOrders();
        }, 500);

    });

    // Menu mobile
    menuButton?.addEventListener('click', function () {

        sidebar?.classList.toggle('is-open');

    });

    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', function (event) {

        if (!sidebar || !menuButton || window.innerWidth > 760) {
            return;
        }

        const clickedInsideSidebar = sidebar.contains(event.target);
        const clickedMenuButton = menuButton.contains(event.target);

        if (!clickedInsideSidebar && !clickedMenuButton) {
            sidebar.classList.remove('is-open');
        }

    });

});
