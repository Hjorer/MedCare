(function () {
    if (window._clinicCustomSelectBound) return;
    window._clinicCustomSelectBound = true;

    function buildCustomSelect(selectEl) {
        if (!selectEl || selectEl.dataset.customized === '1') return;
        selectEl.dataset.customized = '1';
        selectEl.style.display = 'none';

        const wrap = document.createElement('div');
        wrap.className = 'med-select-wrap';
        if (selectEl.classList.contains('border-none')) {
            wrap.dataset.borderless = '1';
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'med-select-trigger';
        if (wrap.dataset.borderless === '1') {
            trigger.style.border = 'none';
            trigger.style.boxShadow = 'none';
        }

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const arrowSvg = document.createElementNS('http://w3.org', 'svg');
        arrowSvg.setAttribute('viewBox', '0 0 24 24');
        arrowSvg.setAttribute('fill', 'none');
        arrowSvg.setAttribute('stroke', 'currentColor');
        arrowSvg.setAttribute('stroke-width', '2');
        arrowSvg.classList.add('med-select-arrow');
        arrowSvg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />';

        trigger.appendChild(labelSpan);
        trigger.appendChild(arrowSvg);

        const menu = document.createElement('div');
        menu.className = 'med-select-menu';

        function syncOptions() {
            menu.innerHTML = '';
            const opts = Array.from(selectEl.options);
            const selectedOpt = opts[selectEl.selectedIndex] || opts[0];
            labelSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

            opts.forEach((opt, idx) => {
                if (opt.hidden || opt.disabled) return;
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'med-select-option' + (idx === selectEl.selectedIndex ? ' selected' : '');
                item.textContent = opt.textContent.trim();

                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    selectEl.selectedIndex = idx;
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    wrap.classList.remove('open');
                    syncOptions();
                });

                menu.appendChild(item);
            });
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const wasOpen = wrap.classList.contains('open');
            document.querySelectorAll('.med-select-wrap.open').forEach((el) => el.classList.remove('open'));
            if (!wasOpen) {
                syncOptions();
                wrap.classList.add('open');
            }
        });

        selectEl.addEventListener('change', syncOptions);

        const observer = new MutationObserver(syncOptions);
        observer.observe(selectEl, { attributes: true, subtree: true, childList: true });

        syncOptions();
        wrap.appendChild(trigger);
        wrap.appendChild(menu);
        selectEl.insertAdjacentElement('afterend', wrap);
    }

    function initAllSelects(root = document) {
        root.querySelectorAll('select').forEach(buildCustomSelect);
    }

    document.addEventListener('click', () => {
        document.querySelectorAll('.med-select-wrap.open').forEach((el) => el.classList.remove('open'));
    });

    document.addEventListener('DOMContentLoaded', () => initAllSelects());
    document.addEventListener('clinic:page-loaded', () => initAllSelects());
    window.refreshCustomSelects = () => initAllSelects();
    const bodyObserver = new MutationObserver((mutations) => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (node instanceof HTMLElement) {
                    if (node.tagName === 'SELECT') buildCustomSelect(node);
                    else node.querySelectorAll?.('select').forEach(buildCustomSelect);
                }
            }
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        initAllSelects();
        bodyObserver.observe(document.body, { childList: true, subtree: true });
    });
})();
