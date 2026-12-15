(function () {
    if (window._doctorDashboardAjaxBound) return;
    window._doctorDashboardAjaxBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'DOCTOR-DASHBOARD';

    function applyQueueFilter() {
        const status = document.getElementById('status-filter')?.value || 'all';
        document.querySelectorAll('#doctor-queue-tbody .queue-row').forEach((row) => {
            const match = status === 'all' || row.getAttribute('data-status') === status;
            row.style.display = match ? '' : 'none';
        });
    }

    function clearNotesInputs() {
        const diag = document.getElementById('cv-diagnosis');
        const notes = document.getElementById('cv-notes');
        if (diag) diag.value = '';
        if (notes) notes.value = '';
    }

    async function refreshDoctorDashboard(url = window.location.pathname, pushHistory = false) {
        const target = new URL(url, window.location.origin);
        target.searchParams.set('_t', String(Date.now()));

        const res = await Api.request(target.toString(), {
            accept: 'text/html',
            silentErrors: true
        }, MODULE);

        if (!res.ok || typeof res.data !== 'string') return;

        const doc = new DOMParser().parseFromString(res.data, 'text/html');
        const ids = [
            'kpi-queue-total',
            'kpi-queue-waiting',
            'kpi-queue-done',
            'doctor-schedule-list',
            'current-visit-card',
            'doctor-queue-tbody'
        ];

        ids.forEach((id) => {
            const nextEl = doc.getElementById(id);
            const curEl = document.getElementById(id);
            if (nextEl && curEl) {
                curEl.innerHTML = nextEl.innerHTML;
            }
        });

        clearNotesInputs();
        applyQueueFilter();

        if (pushHistory) {
            window.history.pushState({ doctorUrl: url }, '', url);
        }
    }

    document.addEventListener('change', async (e) => {
        if (e.target.id === 'status-filter') {
            applyQueueFilter();
            return;
        }

        const sel = e.target.closest('.doctor-status-select');
        if (!sel) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        const url = sel.dataset.statusUrl;
        if (!url) return;

        const fd = new FormData();
        fd.append('_token', Api.getCsrf(sel));
        fd.append('_method', 'PATCH');
        fd.append('status', sel.value);

        sel.disabled = true;
        try {
            const res = await Api.request(url, {
                method: 'POST',
                csrf: Api.getCsrf(sel),
                preventDuplicate: true,
                lockKey: `DOC_STATUS:${url}`,
                body: fd
            }, MODULE);

            if (res.ok) {
                await refreshDoctorDashboard(window.location.pathname, false);
                UI?.toast('Статус приема обновлен', 'success');
            }
        } finally {
            sel.disabled = false;
        }
    }, true);

    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        const isNotes = form.id === 'doctor-notes-form';
        const isAdd = form.id === 'doctor-add-form';
        if (!isNotes && !isAdd) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        const actionUrl = form.getAttribute('action');
        if (!actionUrl) return;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const fd = new FormData(form);
            if (isNotes) {
                fd.set('status', 'completed');
            }

            const res = await Api.request(actionUrl, {
                method: 'POST',
                csrf: Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: isNotes ? 'DOC_NOTES_SUBMIT' : 'DOC_ADD_APPOINTMENT',
                body: fd
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            if (isNotes) {
                clearNotesInputs();
                window.history.replaceState({}, '', window.location.pathname);
                await refreshDoctorDashboard(window.location.pathname, false);
                UI?.toast('Прием завершен и сохранен в карту', 'success');
            } else if (isAdd) {
                UI?.closeModal('doctor-add-modal');
                form.reset();
                await refreshDoctorDashboard(window.location.href, false);
                UI?.toast('Пациент записан на прием', 'success');
            }
        } finally {
            if (btn) btn.disabled = false;
        }
    }, true);

    document.addEventListener('click', async (e) => {
        const link = e.target.closest('a.doctor-open-visit');
        if (!link) return;

        e.preventDefault();
        e.stopImmediatePropagation();
        await refreshDoctorDashboard(link.href, true);
    }, true);

    window.addEventListener('popstate', () => {
        if (document.getElementById('doctor-dashboard-root')) {
            refreshDoctorDashboard(window.location.href, false);
        }
    });

    Log?.info(MODULE, 'Модуль рабочего места врача загружен');
})();
