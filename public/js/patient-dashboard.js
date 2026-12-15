(function () {
    if (window._clinicPatientDashBound) return;
    window._clinicPatientDashBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'PATIENT-DASHBOARD';

    function activateStep(stepNum) {
        document.querySelectorAll('.step-tab').forEach((el) => {
            el.classList.remove('bg-sky-50', 'text-sky-600');
            el.classList.add('bg-slate-50', 'text-slate-700');
        });
        const activeTab = document.getElementById('step-tab-' + stepNum);
        if (activeTab) {
            activeTab.classList.remove('bg-slate-50', 'text-slate-700');
            activeTab.classList.add('bg-sky-50', 'text-sky-600');
        }
    }

    function selectBookingTime(btn, timeVal, labelTime) {
        if (btn?.disabled) return;
        activateStep(3);
        const timeInput = document.getElementById('selected-time-input');
        const summaryTime = document.getElementById('summary-time');
        if (timeInput) timeInput.value = timeVal;
        if (summaryTime) summaryTime.innerText = labelTime;

        document.querySelectorAll('.time-btn').forEach((el) => {
            if (el.disabled) return;
            el.classList.remove('border-sky-500', 'bg-sky-50', 'text-sky-600');
            el.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
        });
        if (btn) {
            btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
            btn.classList.add('border-sky-500', 'bg-sky-50', 'text-sky-600');
        }
    }

    function syncAvailableSlots() {
        const form = document.querySelector('#book form');
        const doctorId = Number(document.getElementById('doctor-select')?.value || 0);
        const dateVal = document.getElementById('selected-date-input')?.value || '';
        const timeInput = document.getElementById('selected-time-input');
        const summaryTime = document.getElementById('summary-time');

        let booked = [];
        try {
            booked = JSON.parse(form?.dataset.bookedSlots || '[]');
        } catch (e) {
            booked = [];
        }

        const busyTimes = new Set(
            booked
                .filter((s) => Number(s.doctor_id) === doctorId && s.date === dateVal)
                .map((s) => s.time)
        );

        let firstFreeBtn = null;
        let currentIsBusy = false;

        document.querySelectorAll('.time-btn').forEach((btn) => {
            const val = btn.dataset.time || '';
            const isBusy = busyTimes.has(val);

            btn.disabled = isBusy;
            if (isBusy) {
                btn.classList.remove('border-sky-500', 'bg-sky-50', 'text-sky-600', 'bg-white', 'text-slate-700', 'hover:border-sky-300');
                btn.classList.add('border-slate-100', 'bg-slate-100', 'text-slate-400', 'line-through', 'cursor-not-allowed');
                btn.title = 'Это время уже занято';
                if (timeInput?.value === val) currentIsBusy = true;
            } else {
                btn.classList.remove('border-slate-100', 'bg-slate-100', 'text-slate-400', 'line-through', 'cursor-not-allowed');
                btn.title = '';
                if (!firstFreeBtn) firstFreeBtn = btn;
                if (timeInput?.value === val) {
                    btn.classList.add('border-sky-500', 'bg-sky-50', 'text-sky-600');
                } else {
                    btn.classList.add('border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-sky-300');
                }
            }
        });

        if (currentIsBusy || !timeInput?.value) {
            if (firstFreeBtn) {
                selectBookingTime(firstFreeBtn, firstFreeBtn.dataset.time, firstFreeBtn.textContent.trim());
            } else if (timeInput) {
                timeInput.value = '';
                if (summaryTime) summaryTime.innerText = 'нет свободного времени';
            }
        }
    }

    function selectBookingDate(btn, isoDate, labelDate) {
        activateStep(2);
        const dateInput = document.getElementById('selected-date-input');
        const summaryDate = document.getElementById('summary-date');
        if (dateInput) dateInput.value = isoDate;
        if (summaryDate) summaryDate.innerText = labelDate;

        document.querySelectorAll('.date-btn').forEach((el) => {
            el.classList.remove('bg-sky-600', 'text-white');
            el.classList.add('bg-slate-50', 'text-slate-700');
        });
        btn.classList.remove('bg-slate-50', 'text-slate-700');
        btn.classList.add('bg-sky-600', 'text-white');

        syncAvailableSlots();
    }

    function updateFee() {
        const sel = document.getElementById('service-select');
        const feeDisplay = document.getElementById('fee-display');
        if (!sel || !feeDisplay) return;
        const price = sel.options[sel.selectedIndex]?.getAttribute('data-price');
        if (price) feeDisplay.innerText = price + ' ₽';
    }

    function onDoctorChange() {
        const docSel = document.getElementById('doctor-select');
        const srvSel = document.getElementById('service-select');
        if (!docSel || !srvSel) return;

        const specId = docSel.options[docSel.selectedIndex]?.dataset.specialtyId || '';
        let firstVisibleOption = null;

        Array.from(srvSel.options).forEach((opt) => {
            const match = !specId || opt.dataset.specialtyId === specId;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && !firstVisibleOption) firstVisibleOption = opt;
        });

        if (firstVisibleOption) {
            srvSel.value = firstVisibleOption.value;
        }
        updateFee();
        syncAvailableSlots();
        function preselectDoctorFromQuery() {
            const docId = new URLSearchParams(window.location.search).get('doctor_id');
            const docSel = document.getElementById('doctor-select');
            if (docId && docSel) {
                docSel.value = docId;
            }
            onDoctorChange();
        }
    }

    function openRecordModal(doctor, date, diagnosis, notes) {
        const meta = document.getElementById('rec-meta');
        const diag = document.getElementById('rec-diagnosis');
        const note = document.getElementById('rec-notes');
        if (meta) meta.innerText = doctor + ' • Прием от ' + date;
        if (diag) diag.innerText = diagnosis;
        if (note) note.innerText = notes;
        UI?.openModal('record-modal');
    }

    async function refreshPatientSections() {
        const res = await Api.request(window.location.href, {
            accept: 'text/html',
            silentErrors: true
        }, MODULE);

        if (!res.ok || typeof res.data !== 'string') return;

        const doc = new DOMParser().parseFromString(res.data, 'text/html');
        const curMain = document.getElementById('app-main');
        const nextMain = doc.getElementById('app-main');

        if (curMain && nextMain) {
            const curSections = curMain.querySelectorAll('section');
            const nextSections = nextMain.querySelectorAll('section');
            if (curSections[0] && nextSections[0]) {
                curSections[0].innerHTML = nextSections[0].innerHTML;
            }
            if (curSections[2] && nextSections[2]) {
                curSections[2].innerHTML = nextSections[2].innerHTML;
            }

            const curForm = curMain.querySelector('#book form');
            const nextForm = nextMain.querySelector('#book form');
            if (curForm && nextForm && nextForm.dataset.bookedSlots) {
                curForm.dataset.bookedSlots = nextForm.dataset.bookedSlots;
                syncAvailableSlots();
            }
        }
    }

    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        const isBookingForm = Boolean(form.closest('#book'));
        const isCancelForm = Boolean(form.closest('#app-main section:first-of-type')) && form.querySelector('input[value="PATCH"]');

        if (!isBookingForm && !isCancelForm) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        if (isBookingForm && !document.getElementById('selected-time-input')?.value) {
            UI?.toast('Выберите свободное время для записи', 'warning');
            return;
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
                preventDuplicate: true,
                lockKey: isBookingForm ? 'PATIENT_BOOK' : `PATIENT_CANCEL:${actionUrl}`,
                body: new FormData(form)
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            if (isBookingForm) {
                UI?.toast('Вы успешно записаны на прием', 'success');
                await refreshPatientSections();
                UI?.scrollToSection('#app-main');
            } else {
                const card = form.closest('.bg-white.rounded-xl');
                if (card) {
                    card.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.96)';
                }
                UI?.toast('Запись отменена', 'info');
                setTimeout(() => refreshPatientSections(), 240);
            }
        } finally {
            if (btn) btn.disabled = false;
        }
    }, true);
    function downloadMedicalHistory() {
        const rows = Array.from(document.querySelectorAll('.patient-history-row'));
        if (!rows.length) {
            UI?.toast('История визитов пока пуста', 'warning');
            return;
        }

        const esc = Api?.escapeHtml || ((s) => String(s ?? ''));
        let trs = '';
        rows.forEach((r) => {
            trs += `<tr>
                <td>${esc(r.dataset.date)}</td>
                <td>${esc(r.dataset.doctor)}</td>
                <td>${esc(r.dataset.service)}</td>
                <td><strong>${esc(r.dataset.diagnosis)}</strong></td>
                <td>${esc(r.dataset.notes)}</td>
            </tr>`;
        });

        const html = `<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8">
            <title>Медицинская карта пациента — МедКеа</title>
            <style>
                body { font-family: Arial, sans-serif; color: #0F172A; padding: 28px; }
                h1 { font-size: 18px; margin: 0 0 6px; color: #0284C7; }
                p { font-size: 12px; color: #64748B; margin: 0 0 18px; }
                table { width: 100%; border-collapse: collapse; font-size: 12px; }
                th, td { border: 1px solid #CBD5E1; padding: 9px 11px; text-align: left; vertical-align: top; }
                th { background: #F1F5F9; font-weight: bold; }
            </style></head><body>
            <h1>Электронная медицинская карта — МедКеа Клиника</h1>
            <p>Выписка из истории приёмов • Сформировано ${new Date().toLocaleDateString('ru-RU')}</p>
            <table>
                <thead><tr><th>Дата</th><th>Врач</th><th>Услуга</th><th>Диагноз (МКБ-10)</th><th>Назначения и заметки</th></tr></thead>
                <tbody>${trs}</tbody>
            </table>
            </body></html>`;

        let frame = document.getElementById('medcard-print-frame');
        if (!frame) {
            frame = document.createElement('iframe');
            frame.id = 'medcard-print-frame';
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
        }

        const doc = frame.contentWindow.document;
        doc.open();
        doc.write(html);
        doc.close();

        setTimeout(() => {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }, 150);
    }
    window.downloadMedicalHistory = downloadMedicalHistory;
    window.activateStep = activateStep;
    window.selectBookingDate = selectBookingDate;
    window.selectBookingTime = selectBookingTime;
    window.updateFee = updateFee;
    window.onDoctorChange = onDoctorChange;
    window.syncAvailableSlots = syncAvailableSlots;
    window.openRecordModal = openRecordModal;

    document.addEventListener('DOMContentLoaded', onDoctorChange);
    document.addEventListener('clinic:page-loaded', onDoctorChange);
    Log?.info(MODULE, 'Модуль кабинета пациента загружен');
})();