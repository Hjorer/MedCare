(function () {
    if (window._clinicAdminDashBound) return;
    window._clinicAdminDashBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'ADMIN-DASHBOARD';

    function setAdminAvatarBox(container, url, sizeClass = 'w-5 h-5') {
        if (!container) return;
        container.innerHTML = '';
        if (url) {
            const img = document.createElement('img');
            img.src = url + (url.startsWith('data:') ? '' : '?t=' + Date.now());
            img.alt = '';
            img.className = 'w-full h-full object-cover';
            container.appendChild(img);
        } else {
            const icon = document.createElement('img');
            icon.src = '/icons/profile icon.svg';
            icon.alt = '';
            icon.className = `${sizeClass} opacity-50`;
            container.appendChild(icon);
        }
    }

    function previewAdminAvatar(inputEl, previewId, removeInputId = null, delBtnId = null) {
        const file = inputEl.files?.[0];
        if (!file) return;
        if (removeInputId) {
            const rem = document.getElementById(removeInputId);
            if (rem) rem.value = '0';
        }
        const reader = new FileReader();
        reader.onload = (ev) => {
            setAdminAvatarBox(document.getElementById(previewId), ev.target.result);
            if (delBtnId) document.getElementById(delBtnId)?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function clearAdminAvatar(inputId, previewId, removeInputId, delBtn) {
        const oldInp = document.getElementById(inputId);
        if (oldInp) {
            const fresh = oldInp.cloneNode(true);
            fresh.value = '';
            oldInp.replaceWith(fresh);
        }
        const rem = document.getElementById(removeInputId);
        if (rem) rem.value = '1';
        setAdminAvatarBox(document.getElementById(previewId), null);
        if (delBtn) delBtn.classList.add('hidden');
    }

    function filterAdminDoctors() {
        const q = (document.getElementById('admin-doc-search')?.value || '').toLowerCase().trim();
        const spec = document.getElementById('admin-doc-spec')?.value || 'all';
        const rows = document.querySelectorAll('.admin-doc-row');

        let visibleCount = 0;
        rows.forEach((row) => {
            const name = (row.dataset.name || '').toLowerCase();
            const rowSpec = row.dataset.spec || '';
            const matchName = !q || name.includes(q);
            const matchSpec = spec === 'all' || rowSpec === spec;
            const isVisible = matchName && matchSpec;
            row.style.display = isVisible ? '' : 'none';
            if (isVisible) visibleCount++;
        });

        const counter = document.getElementById('admin-doctors-counter');
        if (counter) {
            const total = Number(counter.dataset.total || rows.length);
            counter.textContent = visibleCount > 0
                ? `Показано 1–${visibleCount} из ${total} врачей`
                : `Показано 0 из ${total} врачей`;
        }
    }

    async function changeAdminMonth(monthVal) {
        const url = new URL(window.location.href);
        url.searchParams.set('month', monthVal);

        const res = await Api.request(url.toString(), {
            accept: 'text/html',
            silentErrors: true
        }, MODULE);

        if (!res.ok || typeof res.data !== 'string') return;

        const doc = new DOMParser().parseFromString(res.data, 'text/html');
        const nextKpi = doc.getElementById('admin-kpi-grid');
        const curKpi = document.getElementById('admin-kpi-grid');
        if (nextKpi && curKpi) curKpi.innerHTML = nextKpi.innerHTML;

        const exportLink = document.getElementById('admin-export-link');
        if (exportLink) {
            const expUrl = new URL(exportLink.href);
            expUrl.searchParams.set('month', monthVal);
            exportLink.href = expUrl.toString();
        }

        window.history.replaceState({}, '', url.toString());
    }

    async function ajaxDeleteRow(btn, url, csrf) {
        const row = btn.closest('tr');
        btn.disabled = true;

        try {
            const res = await Api.request(url, {
                method: 'DELETE',
                csrf: csrf || Api.getCsrf(),
                preventDuplicate: true,
                lockKey: `ADMIN_DEL:${url}`
            }, MODULE);

            if (!res.ok) {
                btn.disabled = false;
                return;
            }

            const data = res.data || {};
            if (row) {
                row.style.transition = 'opacity 0.25s ease';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 250);
            }

            if (data.user_id) {
                const userRow = document.getElementById('user-row-' + data.user_id);
                if (userRow) {
                    userRow.style.transition = 'opacity 0.25s ease';
                    userRow.style.opacity = '0';
                    setTimeout(() => userRow.remove(), 250);
                }
            }

            UI?.toast(data.message || 'Запись удалена', 'info');
        } catch (err) {
            Log?.error(MODULE, 'Ошибка при удалении строки', err);
            btn.disabled = false;
        }
    }

    async function ajaxChangeRole(selectEl, url, csrf) {
        selectEl.disabled = true;
        try {
            const res = await Api.request(url, {
                method: 'PATCH',
                csrf: csrf || Api.getCsrf(),
                preventDuplicate: true,
                lockKey: `ADMIN_ROLE:${url}`,
                body: { role: selectEl.value }
            }, MODULE);

            if (res.ok) {
                UI?.toast(res.data?.message || 'Роль сохранена', 'success');
            }
        } finally {
            selectEl.disabled = false;
        }
    }

    function openEditDoctorFromBtn(btn) {
        const modal = document.getElementById('edit-doctor-modal');
        UI?.clearFormErrors(modal?.querySelector('form'));

        document.getElementById('edit-doc-id').value = btn.dataset.id || '';
        document.getElementById('edit-doc-name').value = btn.dataset.name || '';
        document.getElementById('edit-doc-schedule').value = btn.dataset.schedule || '';
        document.getElementById('edit-doc-remove-avatar').value = '0';
        const fileInp = document.getElementById('edit-doc-avatar-input');
        if (fileInp) fileInp.value = '';

        const specSel = document.getElementById('edit-doc-spec');
        if (specSel) {
            specSel.value = btn.dataset.specialtyId || '';
            specSel.dispatchEvent(new Event('change'));
        }

        const genSel = document.getElementById('edit-doc-gender');
        if (genSel) {
            genSel.value = btn.dataset.gender || '';
            genSel.dispatchEvent(new Event('change'));
        }

        const birthInp = document.getElementById('edit-doc-birth');
        if (birthInp) {
            birthInp.value = btn.dataset.birthDate || '';
            const triggerSpan = birthInp.nextElementSibling?.querySelector('.med-date-trigger span');
            if (triggerSpan) {
                triggerSpan.textContent = birthInp.value
                    ? birthInp.value.split('-').reverse().join('.')
                    : 'Выберите дату';
            }
        }

        const avatarUrl = btn.dataset.avatarUrl || '';
        setAdminAvatarBox(document.getElementById('edit-doc-avatar-preview'), avatarUrl || null);
        document.getElementById('edit-doc-del-avatar-btn')?.classList.toggle('hidden', !avatarUrl);

        UI?.openModal('edit-doctor-modal');
    }
    async function submitEditDoctor(e, csrf) {
        e.preventDefault();
        const form = e.target;
        const id = document.getElementById('edit-doc-id').value;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const fd = new FormData(form);
            fd.set('remove_avatar', document.getElementById('edit-doc-remove-avatar')?.value || '0');

            const res = await Api.request(`/admin/doctors/${id}/update`, {
                method: 'POST',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `ADMIN_EDIT_DOC:${id}`,
                body: fd
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            const data = res.data;
            const row = document.getElementById('doc-row-' + id);
            if (row) {
                row.dataset.name = (data.name || '').toLowerCase();
                row.dataset.spec = data.specialty || '';
                row.querySelector('.doc-name-cell').innerText = data.name;
                row.querySelector('.doc-spec-cell').innerText = data.specialty;
                row.querySelector('.doc-sched-cell').innerText = data.schedule;

                const avatarCell = row.querySelector('.doc-avatar-cell');
                if (avatarCell) {
                    setAdminAvatarBox(avatarCell, data.avatar_url || null, 'w-4 h-4');
                }

                const editBtn = row.querySelector('button[onclick^="openEditDoctorFromBtn"]');
                if (editBtn) {
                    editBtn.dataset.name = data.name || '';
                    editBtn.dataset.specialtyId = data.specialty_id || '';
                    editBtn.dataset.schedule = data.schedule || '';
                    editBtn.dataset.gender = data.gender || '';
                    editBtn.dataset.birthDate = data.birth_date || '';
                    editBtn.dataset.avatarUrl = data.avatar_url || '';
                }
            }

            UI?.closeModal('edit-doctor-modal');
            UI?.toast(data.message || 'Данные врача обновлены', 'success');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function submitAddDoctor(e, csrf) {
        e.preventDefault();
        const form = e.target;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const res = await Api.request(form.action, {
                method: 'POST',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: 'ADMIN_ADD_DOC',
                body: new FormData(form)
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            form.reset();
            setAdminAvatarBox(document.getElementById('add-doc-avatar-preview'), null);
            UI?.closeModal('add-doctor-modal');
            UI?.toast(res.data?.message || 'Специалист добавлен', 'success');
            setTimeout(() => window.location.reload(), 450);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function openEditService(id, name, price) {
        const modal = document.getElementById('edit-service-modal');
        UI?.clearFormErrors(modal?.querySelector('form'));

        document.getElementById('edit-srv-id').value = id;
        document.getElementById('edit-srv-name').value = name;
        document.getElementById('edit-srv-price').value = price;
        UI?.openModal('edit-service-modal');
    }

    async function submitEditService(e, csrf) {
        e.preventDefault();
        const form = e.target;
        const id = document.getElementById('edit-srv-id').value;
        const name = document.getElementById('edit-srv-name').value;
        const price = document.getElementById('edit-srv-price').value;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const res = await Api.request('/admin/services/' + id, {
                method: 'PATCH',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `ADMIN_EDIT_SRV:${id}`,
                body: { name, price }
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            const data = res.data;
            const row = document.getElementById('srv-row-' + id) || form.closest('tr');
            if (row) {
                const nameCell = row.querySelector('.srv-name-cell');
                const priceCell = row.querySelector('.srv-price-cell');
                if (nameCell) nameCell.innerText = data.name;
                if (priceCell) priceCell.innerText = data.price;
            }

            UI?.closeModal('edit-service-modal');
            UI?.toast(data.message || 'Услуга обновлена', 'success');
            setTimeout(() => window.location.reload(), 350);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function submitAddService(e, csrf) {
        e.preventDefault();
        const form = e.target;
        const payload = Object.fromEntries(new FormData(form).entries());

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const res = await Api.request(form.action, {
                method: 'POST',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: 'ADMIN_ADD_SRV',
                body: payload
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            form.reset();
            UI?.closeModal('add-service-modal');
            UI?.toast(res.data?.message || 'Услуга добавлена', 'success');
            setTimeout(() => window.location.reload(), 350);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function openEditUserFromBtn(btn) {
        const modal = document.getElementById('edit-user-modal');
        UI?.clearFormErrors(modal?.querySelector('form'));

        document.getElementById('edit-usr-id').value = btn.dataset.id || '';
        document.getElementById('edit-usr-name').value = btn.dataset.name || '';
        document.getElementById('edit-usr-email').value = btn.dataset.email || '';
        document.getElementById('edit-usr-remove-avatar').value = '0';
        const fileInp = document.getElementById('edit-usr-avatar-input');
        if (fileInp) fileInp.value = '';

        const roleSel = document.getElementById('edit-usr-role');
        if (roleSel) {
            roleSel.value = btn.dataset.role || 'patient';
            roleSel.dispatchEvent(new Event('change'));
        }

        const genSel = document.getElementById('edit-usr-gender');
        if (genSel) {
            genSel.value = btn.dataset.gender || '';
            genSel.dispatchEvent(new Event('change'));
        }

        const birthInp = document.getElementById('edit-usr-birth');
        if (birthInp) {
            birthInp.value = btn.dataset.birthDate || '';
            const triggerSpan = birthInp.nextElementSibling?.querySelector('.med-date-trigger span');
            if (triggerSpan) {
                triggerSpan.textContent = birthInp.value
                    ? birthInp.value.split('-').reverse().join('.')
                    : 'Выберите дату';
            }
        }

        const avatarUrl = btn.dataset.avatarUrl || '';
        setAdminAvatarBox(document.getElementById('edit-usr-avatar-preview'), avatarUrl || null);
        document.getElementById('edit-usr-del-avatar-btn')?.classList.toggle('hidden', !avatarUrl);

        UI?.openModal('edit-user-modal');
    }

    async function submitEditUser(e, csrf) {
        e.preventDefault();
        const form = e.target;
        const id = document.getElementById('edit-usr-id').value;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;
        try {
            const fd = new FormData(form);
            fd.set('remove_avatar', document.getElementById('edit-usr-remove-avatar')?.value || '0');

            const res = await Api.request(`/admin/users/${id}/details`, {
                method: 'POST',
                csrf: csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `ADMIN_EDIT_USR:${id}`,
                body: fd
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            const data = res.data;
            const row = document.getElementById('user-row-' + id);
            if (row) {
                row.querySelector('.usr-name-cell').innerText = data.name;
                row.querySelector('.usr-email-cell').innerText = data.email;
                const sel = row.querySelector('select');
                if (sel) {
                    sel.value = data.role;
                    sel.value = data.role;
                    sel.dispatchEvent(new Event('change'));
                }

                const editBtn = row.querySelector('button[onclick^="openEditUserFromBtn"]');
                if (editBtn) {
                    editBtn.dataset.name = data.name || '';
                    editBtn.dataset.email = data.email || '';
                    editBtn.dataset.role = data.role || 'patient';
                    editBtn.dataset.gender = data.gender || '';
                    editBtn.dataset.birthDate = data.birth_date || '';
                    editBtn.dataset.avatarUrl = data.avatar_url || '';
                }
            }

            const docRow = document.querySelector(`tr[data-user-id="${id}"]`);
            if (docRow) {
                const avatarCell = docRow.querySelector('.doc-avatar-cell');
                if (avatarCell) {
                    setAdminAvatarBox(avatarCell, data.avatar_url || null, 'w-4 h-4');
                }
            }
            if (String(id) === String(document.body.dataset.authId || '')) {
                const topAvatar = document.getElementById('header-user-avatar');
                if (topAvatar) {
                    setAdminAvatarBox(topAvatar, data.avatar_url || null, 'w-4 h-4');
                }
                const topName = document.querySelector('header .whitespace-nowrap');
                if (topName && data.name) topName.textContent = data.name;
            }
            UI?.closeModal('edit-user-modal');
            UI?.toast(data.message || 'Данные пользователя обновлены', 'success');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function deleteUserFromModal(csrf) {
        const id = document.getElementById('edit-usr-id')?.value;
        if (!id) return;

        const res = await Api.request('/admin/users/' + id, {
            method: 'DELETE',
            csrf: csrf || Api.getCsrf(),
            preventDuplicate: true,
            lockKey: `ADMIN_DEL_USR:${id}`
        }, MODULE);

        if (!res.ok) return;

        const row = document.getElementById('user-row-' + id);
        if (row) {
            row.style.transition = 'opacity 0.25s ease';
            row.style.opacity = '0';
            setTimeout(() => row.remove(), 250);
        }

        const docRow = document.querySelector(`tr[data-user-id="${id}"]`);
        if (docRow) {
            docRow.style.transition = 'opacity 0.25s ease';
            docRow.style.opacity = '0';
            setTimeout(() => docRow.remove(), 250);
        }

        UI?.closeModal('edit-user-modal');
        UI?.toast(res.data?.message || 'Пользователь удален', 'info');
    }

    window.previewAdminAvatar = previewAdminAvatar;
    window.clearAdminAvatar = clearAdminAvatar;
    window.filterAdminDoctors = filterAdminDoctors;
    window.changeAdminMonth = changeAdminMonth;
    window.ajaxDeleteRow = ajaxDeleteRow;
    window.ajaxChangeRole = ajaxChangeRole;
    window.openEditDoctorFromBtn = openEditDoctorFromBtn;
    window.submitEditDoctor = submitEditDoctor;
    window.submitAddDoctor = submitAddDoctor;
    window.openEditService = openEditService;
    window.submitEditService = submitEditService;
    window.submitAddService = submitAddService;
    window.openEditUserFromBtn = openEditUserFromBtn;
    window.submitEditUser = submitEditUser;
    window.deleteUserFromModal = deleteUserFromModal;

    Log?.info(MODULE, 'Модуль панели администратора загружен');
})();
