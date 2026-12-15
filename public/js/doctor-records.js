(function () {
    if (window._clinicDoctorRecordsBound) return;
    window._clinicDoctorRecordsBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'DOCTOR-RECORDS';

    function filterDoctorRecords() {
        const q = (document.getElementById('records-search-input')?.value || '')
            .toLowerCase()
            .trim();
        const period = document.getElementById('records-period-filter')?.value || 'all';

        const now = new Date();
        const todayStr = now.toISOString().slice(0, 10);

        const weekAgo = new Date(now);
        weekAgo.setDate(now.getDate() - 7);
        const weekStr = weekAgo.toISOString().slice(0, 10);

        const monthAgo = new Date(now);
        monthAgo.setDate(now.getDate() - 30);
        const monthStr = monthAgo.toISOString().slice(0, 10);

        document.querySelectorAll('.doctor-record-row').forEach((row) => {
            const patient = (row.dataset.patient || '').toLowerCase();
            const date = row.dataset.date || '';

            const matchPatient = !q || patient.includes(q);
            let matchPeriod = true;

            if (period === 'today') {
                matchPeriod = date === todayStr;
            } else if (period === 'week') {
                matchPeriod = date >= weekStr;
            } else if (period === 'month') {
                matchPeriod = date >= monthStr;
            }

            row.style.display = matchPatient && matchPeriod ? '' : 'none';
        });
    }

    function viewDoctorNotesModal(id, patient, date) {
        const btn = document.getElementById('rec-btn-' + id);
        const meta = document.getElementById('view-note-meta');
        const diag = document.getElementById('view-note-diagnosis');
        const text = document.getElementById('view-note-text');

        if (meta) meta.innerText = patient + ' • Визит от ' + date;
        if (diag) diag.innerText = btn?.dataset.diagnosis || 'Диагноз не указан';
        if (text) text.innerText = btn?.dataset.notes || 'Клинические заметки отсутствуют.';

        UI?.openModal('view-notes-modal');
    }

    function editDoctorNotesModal(id, patient, date, updateUrl) {
        const btn = document.getElementById('rec-btn-' + id);
        const form = document.getElementById('edit-record-notes-form');
        if (!form) return;

        UI?.clearFormErrors(form);
        document.getElementById('edit-note-id').value = id;
        document.getElementById('edit-note-meta').innerText = patient + ' • Визит от ' + date;
        document.getElementById('edit-note-diagnosis').value = btn ? btn.dataset.diagnosis : '';
        document.getElementById('edit-note-text').value = btn ? btn.dataset.notes : '';
        form.dataset.url = updateUrl;

        UI?.openModal('edit-notes-modal');
    }

    async function saveEditedRecordNotes(e, csrf) {
        e.preventDefault();
        const form = e.target;
        const id = document.getElementById('edit-note-id')?.value;
        const diagnosis = document.getElementById('edit-note-diagnosis')?.value || '';
        const notes = document.getElementById('edit-note-text')?.value || '';
        const updateUrl = form.dataset.url;

        if (!updateUrl) {
            Log?.error(MODULE, 'Не указан data-url у формы редактирования заключения');
            return;
        }

        UI?.clearFormErrors(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await Api.request(updateUrl, {
                method: 'PATCH',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `DOC_EDIT_RECORD:${id}`,
                body: { diagnosis, notes }
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            const btn = document.getElementById('rec-btn-' + id);
            if (btn) {
                btn.dataset.diagnosis = diagnosis;
                btn.dataset.notes = notes;
            }

            UI?.closeModal('edit-notes-modal');
            UI?.toast('Заключение обновлено', 'success');
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    window.filterDoctorRecords = filterDoctorRecords;
    window.viewDoctorNotesModal = viewDoctorNotesModal;
    window.editDoctorNotesModal = editDoctorNotesModal;
    window.saveEditedRecordNotes = saveEditedRecordNotes;

    Log?.info(MODULE, 'Модуль карт пациентов врача загружен');
})();
