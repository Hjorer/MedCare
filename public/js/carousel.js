(function () {
    if (window._clinicCarouselBound) return;
    window._clinicCarouselBound = true;

    function scrollClinicCarousel(trackId, direction = 1) {
        const track = document.getElementById(trackId);
        if (!track) return;

        if (track.dataset.carouselMode === 'focus') {
            moveFocusCarousel(track, direction);
            return;
        }

        if (track.dataset.carouselMode === 'paged') {
            const currentPage = Number(track.dataset.page || 0);
            const totalPages = Number(track.dataset.totalPages || 1);
            const nextPage = (currentPage + direction + totalPages) % totalPages;
            goToPagedCarousel(trackId, nextPage);
            return;
        }

        const cards = Array.from(track.querySelectorAll('[data-carousel-card]'));
        if (!cards.length) return;
        const cur = Number(track.dataset.singleIndex || 0);
        const next = (cur + direction + cards.length) % cards.length;
        track.dataset.singleIndex = String(next);
        track.scrollTo({ left: cards[next].offsetLeft, behavior: 'smooth' });
    }

        function updateFocusState(track, activeIdx, instant = false) {
        const cards = Array.from(track.querySelectorAll('.med-focus-card'));
        const origCount = Number(track.dataset.origCount || cards.length);
        if (!cards.length) return;

        const safeIdx = Math.max(0, Math.min(activeIdx, cards.length - 1));
        track.dataset.activeIndex = String(safeIdx);

        cards.forEach((card, idx) => {
            card.classList.toggle('is-center', idx === safeIdx);
        });

        const targetCard = cards[safeIdx];
        if (targetCard) {
            const trackRect = track.getBoundingClientRect();
            const cardRect = targetCard.getBoundingClientRect();
            const trackCenter = trackRect.left + (trackRect.width / 2);
            const cardCenter = cardRect.left + (cardRect.width / 2);
            const delta = cardCenter - trackCenter;

            track.scrollTo({
                left: Math.max(0, track.scrollLeft + delta),
                behavior: instant ? 'auto' : 'smooth'
            });
        }

        const realIdx = ((safeIdx % origCount) + origCount) % origCount;
        const dotsWrap = document.getElementById(track.id + '-dots');
        if (dotsWrap) {
            dotsWrap.querySelectorAll('.med-carousel-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === realIdx);
            });
        }
    }

    function moveFocusCarousel(track, direction) {
        const cards = Array.from(track.querySelectorAll('.med-focus-card'));
        const origCount = Number(track.dataset.origCount || 0);
        if (!cards.length || !origCount) return;

        let cur = Number(track.dataset.activeIndex || origCount);
        let next = cur + direction;

        if (origCount > 1) {
            if (next < origCount) {
                cur += origCount;
                next += origCount;
                updateFocusState(track, cur, true);
            } else if (next >= origCount * 2) {
                cur -= origCount;
                next -= origCount;
                updateFocusState(track, cur, true);
            }
        } else {
            next = 0;
        }

        requestAnimationFrame(() => {
            updateFocusState(track, next, false);
        });
    }

    function initFocusCarousels() {
        document.querySelectorAll('[data-carousel-mode="focus"]').forEach((track) => {
            const origCards = Array.from(track.querySelectorAll('.med-focus-card'));
            const origCount = origCards.length;
            if (!origCount) return;

            track.dataset.origCount = String(origCount);

            if (origCount > 1 && track.dataset.cloned !== '1') {
                track.dataset.cloned = '1';
                const beforeFrag = document.createDocumentFragment();
                const afterFrag = document.createDocumentFragment();

                origCards.forEach((c) => {
                    beforeFrag.appendChild(c.cloneNode(true));
                    afterFrag.appendChild(c.cloneNode(true));
                });

                track.prepend(beforeFrag);
                track.appendChild(afterFrag);
            }

            const allCards = Array.from(track.querySelectorAll('.med-focus-card'));

            const dotsWrap = document.getElementById(track.id + '-dots');
            if (dotsWrap) {
                dotsWrap.innerHTML = '';
                for (let i = 0; i < origCount; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'med-carousel-dot';
                    dot.addEventListener('click', () => {
                        const targetIdx = origCount > 1 ? origCount + i : i;
                        updateFocusState(track, targetIdx, false);
                    });
                    dotsWrap.appendChild(dot);
                }
            }

            allCards.forEach((card, idx) => {
                card.addEventListener('click', (e) => {
                    if (!card.classList.contains('is-center') && !e.target.closest('a')) {
                        const cur = Number(track.dataset.activeIndex || 0);
                        moveFocusCarousel(track, idx - cur);
                    }
                });
            });

            let wheelLock = false;
            track.addEventListener('wheel', (e) => {
                if (Math.abs(e.deltaY) > 0 || Math.abs(e.deltaX) > 0) {
                    e.preventDefault();
                    if (wheelLock) return;
                    wheelLock = true;
                    const dir = (e.deltaY + e.deltaX) > 0 ? 1 : -1;
                    moveFocusCarousel(track, dir);
                    setTimeout(() => { wheelLock = false; }, 320);
                }
            }, { passive: false });

            const startIdx = origCount > 1 ? origCount : 0;
            setTimeout(() => updateFocusState(track, startIdx, true), 40);
        });
    }

    function goToPagedCarousel(trackId, pageIdx) {
        const track = document.getElementById(trackId);
        if (!track) return;

        const perPage = Number(track.dataset.perPage || 4);
        const items = Array.from(track.querySelectorAll('[data-paged-item]'));
        const totalPages = Math.max(1, Math.ceil(items.length / perPage));
        const safePage = Math.max(0, Math.min(pageIdx, totalPages - 1));

        track.dataset.page = String(safePage);
        track.dataset.totalPages = String(totalPages);

        const start = safePage * perPage;
        const end = start + perPage;

        items.forEach((item, idx) => {
            const show = idx >= start && idx < end;
            item.style.display = show ? '' : 'none';
            if (show) {
                item.classList.remove('page-animate-in');
                void item.offsetWidth;
                item.classList.add('page-animate-in');
            }
        });

        const dotsWrap = document.getElementById(trackId + '-dots');
        if (dotsWrap) {
            dotsWrap.querySelectorAll('.med-carousel-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === safePage);
            });
        }
    }

    function initPagedCarousels() {
        document.querySelectorAll('[data-carousel-mode="paged"]').forEach((track) => {
            const perPage = Number(track.dataset.perPage || 4);
            const items = Array.from(track.querySelectorAll('[data-paged-item]'));
            const totalPages = Math.max(1, Math.ceil(items.length / perPage));

            const dotsWrap = document.getElementById(track.id + '-dots');
            if (dotsWrap) {
                dotsWrap.innerHTML = '';
                if (totalPages > 1) {
                    for (let i = 0; i < totalPages; i++) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.className = 'med-carousel-dot';
                        dot.addEventListener('click', () => goToPagedCarousel(track.id, i));
                        dotsWrap.appendChild(dot);
                    }
                }
            }

            goToPagedCarousel(track.id, 0);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initFocusCarousels();
        initPagedCarousels();
    });

    window.scrollClinicCarousel = scrollClinicCarousel;
    window.goToPagedCarousel = goToPagedCarousel;
})();
