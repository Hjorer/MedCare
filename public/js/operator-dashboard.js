(function () {
    if (window._clinicOperatorDashBound) return;
    window._clinicOperatorDashBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'OPERATOR-DASHBOARD';

    function setPatientErrorBanner(show, text = 'Пациент не найден. Выберите пациента из выпадающего списка.') {
        const banner = document.getElementById('op-patient-error-banner');
        const search = document.getElementById('op-patient-search');
        if (!banner) return;

        banner.textContent = text;
        banner.classList.toggle('hidden', !show);
        if (search) {
            search.classList.toggle('field-error-active', show);
        }
    }

    function onOpDoctorChange() {
        const docSel = document.getElementById('op-doctor-select');
        const srvSel = document.getElementById('op-service-select');
        if (!docSel || !srvSel) return;

        const specId = docSel.options[docSel.selectedIndex]?.dataset.specialtyId || '';
        let firstVisible = null;

        Array.from(srvSel.options).forEach((opt) => {
            const match = !specId || opt.dataset.specialtyId === specId;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && !firstVisible) firstVisible = opt;
        });

        if (firstVisible) {
            srvSel.value = firstVisible.value;
        }
    }

    function getMatchRank(option, q) {
        if (!q) return 1;

        const fullLabel = (option.dataset.label || '').toLowerCase().trim();
        const namePart = (option.querySelector('span')?.textContent || fullLabel).toLowerCase().trim();
        const emailPart = fullLabel.includes('(')
            ? fullLabel.slice(fullLabel.lastIndexOf('(') + 1).replace(')', '').trim()
            : '';

        if (namePart.startsWith(q)) return 1;
        if (namePart.split(/\s+/).some((word) => word.startsWith(q))) return 2;
        if (emailPart.startsWith(q)) return 3;
        if (namePart.includes(q) || emailPart.includes(q)) return 4;
        return 0;
    }

    function filterPatients(query) {
        const box = document.getElementById('op-patient-suggestions');
        if (!box) return;

        const q = query.trim().toLowerCase();
        const options = Array.from(box.querySelectorAll('.op-patient-option'));
        const empty = document.getElementById('op-patient-empty');

        const matched = [];
        options.forEach((item) => {
            const rank = getMatchRank(item, q);
            if (rank > 0) {
                item.style.display = '';
                item.classList.remove('hidden');
                matched.push({ item, rank });
            } else {
                item.style.display = 'none';
                item.classList.add('hidden');
            }
        });

        matched.sort((a, b) => a.rank - b.rank);
        matched.forEach(({ item }) => {
            box.insertBefore(item, empty || null);
        });

        if (empty) {
            const showEmpty = matched.length === 0;
            empty.style.display = showEmpty ? '' : 'none';
            empty.classList.toggle('hidden', !showEmpty);
        }

        setPatientErrorBanner(q.length > 0 && matched.length === 0);
        box.classList.remove('hidden');
    }

    async function reloadOpTable(url, pushHistory = false) {
        const fetchUrl = new URL(url, window.location.origin);
        fetchUrl.searchParams.set('_t', String(Date.now()));

        const res = await Api.request(fetchUrl.toString(), {
            accept: 'text/html',
            silentErrors: true
        }, MODULE);

        if (!res.ok || typeof res.data !== 'string') return;

        const doc = new DOMParser().parseFromString(res.data, 'text/html');
        const nextSection = doc.querySelector('table')?.closest('section');
        const curSection = document.querySelector('table')?.closest('section');
        if (nextSection && curSection) {
            curSection.innerHTML = nextSection.innerHTML;
        }

        if (pushHistory) {
            window.history.pushState({ clinicOpUrl: url }, '', url);
        }
    }

    document.addEventListener('focusin', (e) => {
        if (e.target.id === 'op-patient-search') {
            filterPatients(e.target.value);
        }
    });

    document.addEventListener('input', (e) => {
        if (e.target.id !== 'op-patient-search') return;
        const hiddenId = document.getElementById('op-patient-id');
        if (hiddenId) hiddenId.value = '';
        filterPatients(e.target.value);
    });

    document.addEventListener('click', async (e) => {
        const option = e.target.closest('.op-patient-option');
        if (option) {
            const search = document.getElementById('op-patient-search');
            const hiddenId = document.getElementById('op-patient-id');
            const box = document.getElementById('op-patient-suggestions');

            if (hiddenId) hiddenId.value = option.dataset.id || '';
            if (search) search.value = option.dataset.label || '';
            if (box) box.classList.add('hidden');
            setPatientErrorBanner(false);
            return;
        }

        if (!e.target.closest('#op-patient-combobox')) {
            document.getElementById('op-patient-suggestions')?.classList.add('hidden');
        }

        const pageLink = e.target.closest('section a');
        if (pageLink && pageLink.href.includes('page=') && document.getElementById('operator-modal')) {
            e.preventDefault();
            e.stopImmediatePropagation();
            await reloadOpTable(pageLink.href, true);
        }
    }, true);

    document.addEventListener('reset', (e) => {
        if (!e.target.closest('#operator-modal')) return;
        const hiddenId = document.getElementById('op-patient-id');
        if (hiddenId) hiddenId.value = '';
        document.getElementById('op-patient-suggestions')?.classList.add('hidden');
        setPatientErrorBanner(false);
        UI?.clearFormErrors(e.target);
        setTimeout(onOpDoctorChange, 0);
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !document.getElementById('operator-modal')) return;

        const isCreate = Boolean(form.closest('#operator-modal'));
        const isRowAction = Boolean(form.closest('table'));
        if (!isCreate && !isRowAction) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        if (isCreate) {
            const patientId = document.getElementById('op-patient-id')?.value;
            if (!patientId) {
                setPatientErrorBanner(true, 'Пациент не выбран или не найден в базе. Выберите пациента из списка.');
                document.getElementById('op-patient-search')?.focus();
                return;
            }
        }

        const actionUrl = form.getAttribute('action');
        if (!actionUrl) return;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const res = await Api.request(actionUrl, {
                method: 'POST',
                csrf: Api.getCsrf(form),
                accept: 'application/json, text/html',
                preventDuplicate: true,
                lockKey: isCreate ? 'OP_CREATE_APP' : `OP_ROW_ACTION:${actionUrl}`,
                body: new FormData(form)
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            if (isCreate) {
                UI?.closeModal('operator-modal');
                form.reset();
                UI?.toast('Запись создана', 'success');
            } else {
                const isDelete = Boolean(form.querySelector('input[value="DELETE"]'));
                UI?.toast(isDelete ? 'Запись удалена' : 'Запись подтверждена', isDelete ? 'info' : 'success');
            }

            await reloadOpTable(window.location.href, false);
        } finally {
            if (btn) btn.disabled = false;
        }
    }, true);

    window.addEventListener('popstate', () => {
        if (document.getElementById('operator-modal')) {
            reloadOpTable(window.location.href, false);
        }
    });

    window.onOpDoctorChange = onOpDoctorChange;
    document.addEventListener('DOMContentLoaded', onOpDoctorChange);
    document.addEventListener('clinic:page-loaded', onOpDoctorChange);

    Log?.info(MODULE, 'Модуль регистратуры оператора загружен');
})();
