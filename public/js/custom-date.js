(function () {
    if (window._clinicCustomDateBound) return;
    window._clinicCustomDateBound = true;

    const MONTHS_RU = [
        'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
        'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
    ];
    const WEEKDAYS_RU = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];

    function formatDisplayDate(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return 'Выберите дату';
        const [y, m, d] = iso.split('-');
        return `${d}.${m}.${y}`;
    }

    function toIsoDate(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function buildCustomDate(inputEl) {
        if (!inputEl || inputEl.dataset.dateCustomized === '1') return;
        inputEl.dataset.dateCustomized = '1';
        inputEl.style.display = 'none';

        const wrap = document.createElement('div');
        wrap.className = 'med-date-wrap';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'med-date-trigger';

        const textSpan = document.createElement('span');
        textSpan.textContent = formatDisplayDate(inputEl.value);

        const icon = document.createElement('span');
        icon.className = 'text-slate-400';
        icon.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';

        trigger.appendChild(textSpan);
        trigger.appendChild(icon);

        const popover = document.createElement('div');
        popover.className = 'med-date-popover';

        let viewDate = inputEl.value ? new Date(inputEl.value + 'T00:00:00') : new Date();

        function renderCalendar() {
            popover.innerHTML = '';
            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();

            const header = document.createElement('div');
            header.style.cssText = 'display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;';

            const title = document.createElement('span');
            title.className = 'text-xs font-bold text-slate-900';
            title.textContent = `${MONTHS_RU[month]} ${year}`;

            const nav = document.createElement('div');
            nav.style.cssText = 'display:flex;gap:4px;';

            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'w-6 h-6 rounded-md hover:bg-slate-100 text-slate-600 text-xs font-bold cursor-pointer';
            prevBtn.textContent = '‹';
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                viewDate = new Date(year, month - 1, 1);
                renderCalendar();
            });

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'w-6 h-6 rounded-md hover:bg-slate-100 text-slate-600 text-xs font-bold cursor-pointer';
            nextBtn.textContent = '›';
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                viewDate = new Date(year, month + 1, 1);
                renderCalendar();
            });

            nav.appendChild(prevBtn);
            nav.appendChild(nextBtn);
            header.appendChild(title);
            header.appendChild(nav);
            popover.appendChild(header);

            const weekRow = document.createElement('div');
            weekRow.className = 'med-date-grid mb-1';
            WEEKDAYS_RU.forEach((wd) => {
                const el = document.createElement('div');
                el.className = 'text-[10px] font-semibold text-slate-400 py-1';
                el.textContent = wd;
                weekRow.appendChild(el);
            });
            popover.appendChild(weekRow);

            const daysGrid = document.createElement('div');
            daysGrid.className = 'med-date-grid';

            const firstDay = new Date(year, month, 1);
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const prevMonthDays = new Date(year, month, 0).getDate();
            const todayIso = toIsoDate(new Date());

            for (let i = startOffset - 1; i >= 0; i--) {
                const dNum = prevMonthDays - i;
                const dObj = new Date(year, month - 1, dNum);
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'med-date-day other-month';
                cell.textContent = String(dNum);
                cell.addEventListener('click', (e) => {
                    e.stopPropagation();
                    selectIso(toIsoDate(dObj));
                });
                daysGrid.appendChild(cell);
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const dObj = new Date(year, month, d);
                const iso = toIsoDate(dObj);
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'med-date-day';
                if (iso === todayIso) cell.classList.add('today');
                if (iso === inputEl.value) cell.classList.add('selected');
                cell.textContent = String(d);
                cell.addEventListener('click', (e) => {
                    e.stopPropagation();
                    selectIso(iso);
                });
                daysGrid.appendChild(cell);
            }

            popover.appendChild(daysGrid);

            const footer = document.createElement('div');
            footer.style.cssText = 'display:flex;justify-content:space-between;margin-top:10px;padding-top:8px;border-top:1px solid #F1F5F9;';

            const todayBtn = document.createElement('button');
            todayBtn.type = 'button';
            todayBtn.className = 'text-[11px] font-semibold text-sky-600 hover:underline cursor-pointer';
            todayBtn.textContent = 'Сегодня';
            todayBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                selectIso(todayIso);
            });

            footer.appendChild(todayBtn);
            popover.appendChild(footer);
        }

        function selectIso(iso) {
            inputEl.value = iso;
            textSpan.textContent = formatDisplayDate(iso);
            inputEl.dispatchEvent(new Event('change', { bubbles: true }));
            wrap.classList.remove('open');
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const wasOpen = wrap.classList.contains('open');
            document.querySelectorAll('.med-date-wrap.open').forEach((el) => el.classList.remove('open'));
            if (!wasOpen) {
                viewDate = inputEl.value ? new Date(inputEl.value + 'T00:00:00') : new Date();
                renderCalendar();
                wrap.classList.add('open');
            }
        });

        popover.addEventListener('click', (e) => e.stopPropagation());

        const form = inputEl.closest('form');
        if (form) {
            form.addEventListener('reset', () => {
                setTimeout(() => {
                    textSpan.textContent = formatDisplayDate(inputEl.value);
                }, 0);
            });
        }

        wrap.appendChild(trigger);
        wrap.appendChild(popover);
        inputEl.insertAdjacentElement('afterend', wrap);
    }

    function initAllDates(root = document) {
        root.querySelectorAll('input[type="date"]').forEach(buildCustomDate);
    }

    document.addEventListener('click', () => {
        document.querySelectorAll('.med-date-wrap.open').forEach((el) => el.classList.remove('open'));
    });

    const obs = new MutationObserver((mutations) => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (node instanceof HTMLElement) {
                    if (node.matches?.('input[type="date"]')) buildCustomDate(node);
                    else node.querySelectorAll?.('input[type="date"]').forEach(buildCustomDate);
                }
            }
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        initAllDates();
        obs.observe(document.body, { childList: true, subtree: true });
    });
    document.addEventListener('clinic:page-loaded', () => initAllDates());
})();
