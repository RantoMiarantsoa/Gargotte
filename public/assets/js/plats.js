
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('plat-search');
    const platCards = document.querySelectorAll('.plat-card');
    const emptyMessage = document.getElementById('plat-search-empty');

    const menuButton = document.getElementById('menuButton');
    const sidebar = document.getElementById('sidebar');

    let searchTimeout = null;

    // Normaliser le texte pour ignorer les accents
    function normaliserTexte(texte) {
        return texte
            .toLocaleLowerCase('fr')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    // Rechercher les plats
    function rechercherPlats() {

        const recherche = normaliserTexte(searchInput?.value || '');

        let nombreVisible = 0;

        platCards.forEach(function (card) {

            const textePlat = normaliserTexte(
                card.dataset.search || ''
            );

            const correspond = textePlat.includes(recherche);

            card.hidden = !correspond;

            if (correspond) {
                nombreVisible++;
            }
        });

        if (emptyMessage) {
            emptyMessage.hidden =
                nombreVisible > 0 || platCards.length === 0;
        }
    }

    // Recherche avec debounce de 500 ms
    searchInput?.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            rechercherPlats();
        }, 500);

    });

    // Menu mobile
    menuButton?.addEventListener('click', function () {
        sidebar?.classList.toggle('is-open');
    });

});
