(function () {
    if (window._clinicProfileBound) return;
    window._clinicProfileBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'PROFILE';

    function renderAvatarInto(container, url, sizeClass = 'w-6 h-6', roundedClass = 'rounded-xl') {
        if (!container) return;
        container.innerHTML = '';
        if (url) {
            const img = document.createElement('img');
            img.src = url + (url.startsWith('data:') ? '' : '?t=' + Date.now());
            img.alt = '';
            img.className = `w-full h-full object-cover ${roundedClass}`;
            container.appendChild(img);
        } else {
            const icon = document.createElement('img');
            icon.src = '/icons/profile icon.svg';
            icon.alt = '';
            icon.className = `${sizeClass} opacity-50`;
            container.appendChild(icon);
        }
    }

    function setInfoEditMode(editing) {
        const viewWrapper = document.getElementById('profile-view-wrapper');
        const form = document.getElementById('profile-info-form');
        if (!viewWrapper || !form) return;

        viewWrapper.style.display = editing ? 'none' : 'block';
        form.classList.toggle('hidden', !editing);
        UI?.clearFormErrors(form);
    }

    function setPasswordEditMode(editing) {
        const form = document.getElementById('profile-password-form');
        const toggleBtn = document.getElementById('profile-password-toggle');
        if (!form || !toggleBtn) return;

        form.classList.toggle('hidden', !editing);
        toggleBtn.classList.toggle('hidden', editing);
        UI?.clearFormErrors(form);
        if (!editing) form.reset();
    }

    document.addEventListener('change', (e) => {
        if (e.target.id !== 'profile-avatar-input') return;
        const file = e.target.files?.[0];
        if (!file) return;

        const removeInput = document.getElementById('profile-remove-avatar');
        if (removeInput) removeInput.value = '0';

        const reader = new FileReader();
        reader.onload = (ev) => {
            renderAvatarInto(document.getElementById('profile-form-preview'), ev.target.result, 'w-6 h-6', 'rounded-xl');
            document.getElementById('profile-delete-avatar-btn')?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    document.addEventListener('click', (e) => {
        const delBtn = e.target.closest('#profile-delete-avatar-btn');
        if (delBtn) {
            e.preventDefault();
            const oldInput = document.getElementById('profile-avatar-input');
            if (oldInput) {
                const freshInput = oldInput.cloneNode(true);
                freshInput.value = '';
                oldInput.replaceWith(freshInput);
            }
            const removeInput = document.getElementById('profile-remove-avatar');
            if (removeInput) removeInput.value = '1';

            renderAvatarInto(document.getElementById('profile-form-preview'), null, 'w-6 h-6', 'rounded-xl');
            delBtn.classList.add('hidden');
            return;
        }

        if (e.target.closest('#profile-edit-toggle')) {
            setInfoEditMode(true);
            document.getElementById('profile-name')?.focus();
            return;
        }

        if (e.target.closest('#profile-edit-cancel')) {
            setInfoEditMode(false);
            return;
        }

        if (e.target.closest('#profile-password-toggle')) {
            setPasswordEditMode(true);
            document.getElementById('current_password')?.focus();
            return;
        }

        if (e.target.closest('#profile-password-cancel')) {
            setPasswordEditMode(false);
        }
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.id !== 'profile-info-form' && form.id !== 'profile-password-form') return;

        e.preventDefault();
        e.stopImmediatePropagation();

        const actionUrl = form.getAttribute('action');
        if (!actionUrl) return;

        UI?.clearFormErrors(form);
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const fd = new FormData(form);
            const removeFlag = document.getElementById('profile-remove-avatar')?.value || '0';
            fd.set('remove_avatar', removeFlag);

            const res = await Api.request(actionUrl, {
                method: 'POST',
                csrf: Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `PROFILE:${form.id}`,
                body: fd
            }, MODULE);

            if (!res.ok) {
                if (res.status === 422 && res.data?.errors) {
                    UI?.showFormErrors(form, res.data.errors);
                }
                return;
            }

            if (form.id === 'profile-info-form') {
                const u = res.data?.user || {};
                const viewName = document.getElementById('profile-view-name');
                const viewEmail = document.getElementById('profile-view-email');
                const viewGender = document.getElementById('profile-view-gender');
                const viewBirth = document.getElementById('profile-view-birth');
                const cardName = document.getElementById('profile-header-name');
                const cardEmail = document.getElementById('profile-header-email');
                const topHeaderName = document.querySelector('header .whitespace-nowrap');

                if (viewName && u.name) viewName.textContent = u.name;
                if (viewEmail && u.email) viewEmail.textContent = u.email;
                if (cardName && u.name) cardName.textContent = u.name;
                if (cardEmail && u.email) cardEmail.textContent = u.email;
                if (topHeaderName && u.name) topHeaderName.textContent = u.name;
                if (viewGender) viewGender.textContent = u.gender_label || 'Не указан';
                if (viewBirth) {
                    viewBirth.textContent = u.birth_date_formatted
                        ? `${u.birth_date_formatted} (${u.age} лет)`
                        : 'Не указана';
                }

                const newAvatar = u.avatar_url || null;
                renderAvatarInto(document.getElementById('profile-avatar-box'), newAvatar, 'w-7 h-7', 'rounded-2xl');
                renderAvatarInto(document.getElementById('profile-form-preview'), newAvatar, 'w-6 h-6', 'rounded-xl');
                renderAvatarInto(document.getElementById('header-user-avatar'), newAvatar, 'w-4 h-4', 'rounded-full');

                document.getElementById('profile-delete-avatar-btn')?.classList.toggle('hidden', !newAvatar);
                const removeInput = document.getElementById('profile-remove-avatar');
                if (removeInput) removeInput.value = '0';

                setInfoEditMode(false);
                UI?.toast('Профиль успешно обновлён', 'success');
            } else {
                setPasswordEditMode(false);
                UI?.toast('Пароль успешно обновлён', 'success');
            }
        } finally {
            if (btn) btn.disabled = false;
        }
    }, true);

    Log?.info(MODULE, 'Модуль профиля загружен');
})();
