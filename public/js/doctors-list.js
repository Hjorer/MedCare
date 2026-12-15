(function () {
    if (window._clinicDoctorsListBound) return;
    window._clinicDoctorsListBound = true;

    function getCardRank(card, q) {
        if (!q) return 1;
        const name = (card.dataset.name || '').toLowerCase();
        const specName = (card.dataset.specName || '').toLowerCase();
        const services = (card.dataset.services || '').toLowerCase();

        if (name.startsWith(q) || specName.startsWith(q)) return 1;
        if (name.includes(q) || specName.includes(q)) return 2;
        if (services.includes(q)) return 3;
        return 0;
    }

    function filterPublicDoctors() {
        const q = (document.getElementById('pub-doc-search')?.value || '').toLowerCase().trim();
        const spec = document.getElementById('pub-doc-spec')?.value || 'all';
        const grid = document.getElementById('pub-doctors-grid');
        const cards = Array.from(document.querySelectorAll('.pub-doc-card'));
        const empty = document.getElementById('pub-doc-empty');

        const matched = [];
        cards.forEach((card) => {
            const cardSpec = card.dataset.spec || '';
            const matchSpec = spec === 'all' || cardSpec === spec;
            const rank = matchSpec ? getCardRank(card, q) : 0;

            if (rank > 0) {
                card.style.display = '';
                matched.push({ card, rank });
            } else {
                card.style.display = 'none';
            }
        });

        if (grid) {
            matched.sort((a, b) => a.rank - b.rank);
            matched.forEach(({ card }) => grid.appendChild(card));
        }

        if (empty) {
            empty.classList.toggle('hidden', matched.length > 0);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const initialQ = params.get('q');
        const initialSpec = params.get('spec');

        const searchInput = document.getElementById('pub-doc-search');
        const specSelect = document.getElementById('pub-doc-spec');

        if (initialQ && searchInput) searchInput.value = initialQ;
        if (initialSpec && specSelect) {
            specSelect.value = initialSpec;
            specSelect.dispatchEvent(new Event('change'));
        }
        filterPublicDoctors();
    });

    window.filterPublicDoctors = filterPublicDoctors;
})();
