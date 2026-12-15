function highlightAndScrollTo(hash) {
    if (!hash || hash.length <= 1) return;
    const target = document.querySelector(hash);
    if (!target) return;

    const topPos = target.getBoundingClientRect().top + window.scrollY - 88;
    window.scrollTo({ top: topPos, behavior: 'smooth' });
    target.classList.remove('section-highlight');
    void target.offsetWidth;
    target.classList.add('section-highlight');
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash) {
        setTimeout(() => highlightAndScrollTo(window.location.hash), 120);
    }

    document.querySelectorAll('#sidebar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href') || '';
            const linkUrl = new URL(href, window.location.origin);

            if (linkUrl.pathname === window.location.pathname) {
                e.preventDefault();

                if (linkUrl.hash && linkUrl.hash.length > 1) {
                    highlightAndScrollTo(linkUrl.hash);
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }

            document.querySelectorAll('#sidebar-nav .nav-link').forEach(el => {
                el.classList.remove('bg-sky-50', 'text-sky-700');
                el.classList.add('text-slate-600', 'hover:bg-slate-50');
            });
            this.classList.remove('text-slate-600', 'hover:bg-slate-50');
            this.classList.add('bg-sky-50', 'text-sky-700');
        });
    });

});

function showToast(text) {
    let toast = document.getElementById('clinic-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'clinic-toast';
        toast.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99;padding:12px 18px;background:#0F172A;color:#fff;border-radius:12px;font-size:12px;font-weight:600;box-shadow:0 10px 25px rgba(0,0,0,0.15);transition:opacity 0.25s ease;';
        document.body.appendChild(toast);
    }
    toast.innerText = '✓ ' + text;
    toast.style.opacity = '1';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => { toast.style.opacity = '0'; }, 2500);
}

async function ajaxDeleteRow(btn, url, csrf) {
    const row = btn.closest('tr');
    const res = await fetch(url, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
    });
    if (res.ok && row) {
        const data = await res.json();
        row.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
        row.style.opacity = '0';
        row.style.transform = 'translateX(12px)';
        setTimeout(() => row.remove(), 250);

        if (data.user_id) {
            const userRow = document.getElementById('user-row-' + data.user_id);
            if (userRow) {
                userRow.style.transition = 'opacity 0.25s ease';
                userRow.style.opacity = '0';
                setTimeout(() => userRow.remove(), 250);
            }
        }

        showToast(data.message || 'Удалено');
    }
}

async function ajaxChangeRole(selectEl, url, csrf) {
    const res = await fetch(url, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ role: selectEl.value })
    });
    if (res.ok) {
        const data = await res.json();
        showToast(data.message || 'Роль сохранена');
    }
}

function filterAdminDoctors() {
    const q = (document.getElementById('admin-doc-search')?.value || '').toLowerCase();
    const spec = document.getElementById('admin-doc-spec')?.value || 'all';
    document.querySelectorAll('.admin-doc-row').forEach(row => {
        const name = row.dataset.name || '';
        const rowSpec = row.dataset.spec || '';
        const matchName = name.includes(q);
        const matchSpec = (spec === 'all' || rowSpec === spec);
        row.style.display = (matchName && matchSpec) ? '' : 'none';
    });
}
function openEditDoctor(id, name, specialtyId, schedule) {
    document.getElementById('edit-doc-id').value = id;
    document.getElementById('edit-doc-name').value = name;
    document.getElementById('edit-doc-spec').value = specialtyId;
    document.getElementById('edit-doc-schedule').value = schedule;
    const modal = document.getElementById('edit-doctor-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

async function submitEditDoctor(e, csrf) {
    e.preventDefault();
    const id = document.getElementById('edit-doc-id').value;
    const name = document.getElementById('edit-doc-name').value;
    const specialtyId = document.getElementById('edit-doc-spec').value;
    const schedule = document.getElementById('edit-doc-schedule').value;

    const res = await fetch('/admin/doctors/' + id, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ name: name, specialty_id: specialtyId, schedule: schedule })
    });

    if (res.ok) {
        const data = await res.json();
        const row = document.getElementById('doc-row-' + id);
        if (row) {
            row.querySelector('.doc-name-cell').innerText = data.name;
            row.querySelector('.doc-spec-cell').innerText = data.specialty;
            row.querySelector('.doc-sched-cell').innerText = data.schedule;
        }
        document.getElementById('edit-doctor-modal').classList.add('hidden');
        document.getElementById('edit-doctor-modal').classList.remove('flex');
        showToast(data.message);
    }
}

function openEditService(id, name, price) {
    document.getElementById('edit-srv-id').value = id;
    document.getElementById('edit-srv-name').value = name;
    document.getElementById('edit-srv-price').value = price;
    const modal = document.getElementById('edit-service-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

async function submitEditService(e, csrf) {
    e.preventDefault();
    const id = document.getElementById('edit-srv-id').value;
    const name = document.getElementById('edit-srv-name').value;
    const price = document.getElementById('edit-srv-price').value;

    const res = await fetch('/admin/services/' + id, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ name: name, price: price })
    });

    if (res.ok) {
        const data = await res.json();
        const row = document.getElementById('srv-row-' + id);
        if (row) {
            row.querySelector('.srv-name-cell').innerText = data.name;
            row.querySelector('.srv-price-cell').innerText = data.price;
        }
        document.getElementById('edit-service-modal').classList.add('hidden');
        document.getElementById('edit-service-modal').classList.remove('flex');
        showToast(data.message);
    }
}
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    const topPos = target.getBoundingClientRect().top + window.scrollY - 88;
                    window.scrollTo({ top: topPos, behavior: 'smooth' });
                    target.classList.remove('section-highlight');
                    void target.offsetWidth;
                    target.classList.add('section-highlight');
                }
            }
        });
    });

    const gWidget = document.getElementById('chat-widget');
    const gBox = document.getElementById('chat-box');
    const gFab = document.getElementById('chat-fab-btn');
    const gMsgs = document.getElementById('guest-chat-messages');
    const gForm = document.getElementById('guest-chat-form');

    if (gWidget && gBox && gFab) {
        const fetchUrl = gWidget.dataset.fetchUrl;
        const sendUrl = gWidget.dataset.sendUrl;
        const csrf = gWidget.dataset.csrf;
        async function loadGuestMsgs() {
            const res = await fetch(fetchUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const list = await res.json();

            const firstGuestMsg = list.find(m => m.sender_type === 'guest');
            const nameInput = document.getElementById('guest-chat-name');
            if (firstGuestMsg && nameInput && nameInput.type !== 'hidden') {
                nameInput.value = firstGuestMsg.sender_name;
                nameInput.style.display = 'none';
            }

            let html = '<div style="margin-bottom: 12px; padding: 12px 16px;" class="bg-white rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed">Здравствуйте! Напишите, к какому врачу вы хотите записаться или задайте вопрос.</div>';
            list.forEach(msg => {
                const isGuest = msg.sender_type === 'guest';
                html += `<div style="margin-bottom: 12px;" class="flex ${isGuest ? 'justify-end' : 'justify-start'}">
                    <div style="padding: 12px 16px;" class="rounded-2xl max-w-[85%] leading-relaxed ${isGuest ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'}">
                        <p class="text-[11px] opacity-80 mb-1 font-medium">${msg.sender_name}</p>
                        <p class="break-words">${msg.message}</p>
                    </div>
                </div>`;
            });
            gMsgs.innerHTML = html;
            gMsgs.scrollTop = gMsgs.scrollHeight;
        }
        if (gForm) {
            gForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const input = document.getElementById('guest-chat-input');
                const name = document.getElementById('guest-chat-name').value;
                const message = input.value.trim();
                if (!message) return;
                input.value = '';
                const res = await fetch(sendUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ sender_name: name, message: message })
                });
                if (res.ok) await loadGuestMsgs();
            });
        }

        setInterval(() => {
            if (!gBox.classList.contains('hidden')) loadGuestMsgs();
        }, 3000);
    }
});
async function ajaxDeleteChat(btn, url, csrf, sessionId) {
    const item = document.getElementById('chat-item-' + sessionId);
    btn.disabled = true;

    try {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (res.ok) {
            const activeIdSpan = document.getElementById('op-active-guest-id');
            const feed = document.getElementById('operator-chat-feed');
            const shortId = '#' + sessionId.substring(0, 6);

            const isDeletedActive =
                (activeIdSpan && activeIdSpan.textContent.trim() === shortId) ||
                (feed && feed.dataset.session === sessionId);

            if (item) {
                item.remove();
            }

            const remainingItems = document.querySelectorAll('.op-chat-item');
            const counterTitle = document.querySelector('h3');
            if (counterTitle && counterTitle.textContent.includes('Диалоги')) {
                counterTitle.textContent = `Диалоги (${remainingItems.length})`;
            }

            if (isDeletedActive) {
                if (remainingItems.length === 0) {
                    location.reload();
                    return;
                }

                const rightPanel = feed ? feed.parentElement : null;
                if (rightPanel) {
                    rightPanel.innerHTML = `
                        <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
                            <p class="text-sm font-bold text-slate-700">Выберите чат слева</p>
                            <p class="text-xs text-slate-400 mt-1">Нажмите на диалог в списке слева, чтобы открыть переписку.</p>
                        </div>
                    `;
                }
            }

            if (typeof showToast === 'function') {
                showToast('Диалог удален');
            }
        } else {
            btn.disabled = false;
        }
    } catch (e) {
        console.error(e);
        btn.disabled = false;
    }
}
function openEditUser(id, name, email, role) {
    document.getElementById('edit-usr-id').value = id;
    document.getElementById('edit-usr-name').value = name;
    document.getElementById('edit-usr-email').value = email;
    document.getElementById('edit-usr-role').value = role;
    const modal = document.getElementById('edit-user-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

async function submitEditUser(e, csrf) {
    e.preventDefault();
    const id = document.getElementById('edit-usr-id').value;
    const name = document.getElementById('edit-usr-name').value;
    const email = document.getElementById('edit-usr-email').value;
    const role = document.getElementById('edit-usr-role').value;

    const res = await fetch('/admin/users/' + id + '/details', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ name: name, email: email, role: role })
    });

    if (res.ok) {
        const data = await res.json();
        const row = document.getElementById('user-row-' + id);
        if (row) {
            row.querySelector('.usr-name-cell').innerText = data.name;
            row.querySelector('.usr-email-cell').innerText = data.email;
            const sel = row.querySelector('select[name="role"]');
            if (sel) sel.value = data.role;
        }
        document.getElementById('edit-user-modal').classList.add('hidden');
        document.getElementById('edit-user-modal').classList.remove('flex');
        showToast(data.message);
    }
}
async function submitAddDoctor(e, csrf) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());

    const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(payload)
    });

    if (res.ok) {
        const data = await res.json();
        const d = data.doctor;
        const u = data.user;

        const docTbody = document.getElementById('doctors-tbody');
        if (docTbody) {
            docTbody.insertAdjacentHTML('afterbegin', `
                <tr id="doc-row-${d.id}" class="admin-doc-row" data-name="${d.name.toLowerCase()}" data-spec="${d.specialty}">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center">
                                <img src="/icons/profile icon.svg" alt="" class="w-4 h-4 opacity-60">
                            </div>
                            <div>
                                <p class="doc-name-cell font-bold text-slate-900">${d.name}</p>
                                <p class="text-[11px] text-slate-400">${d.email}</p>
                            </div>
                        </div>
                    </td>
                    <td class="doc-spec-cell py-4 px-6 text-slate-700">${d.specialty}</td>
                    <td class="doc-sched-cell py-4 px-6 text-slate-500">${d.schedule}</td>
                    <td class="py-4 px-6"><span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Доступен</span></td>
                    <td class="py-4 px-6 text-right space-x-3">
                        <button type="button" onclick="openEditDoctor(${d.id}, '${d.name}', ${d.specialty_id}, '${d.schedule}')" class="font-medium text-sky-600 hover:underline">Изменить</button>
                        <button type="button" onclick="ajaxDeleteRow(this, '/admin/doctors/${d.id}', '${csrf}')" class="font-medium text-red-500 hover:underline">Удалить</button>
                    </td>
                </tr>
            `);
        }

        const usrTbody = document.getElementById('users-tbody');
        if (usrTbody) {
            usrTbody.insertAdjacentHTML('afterbegin', `
                <tr id="user-row-${u.id}">
                    <td class="py-3.5 px-6">
                        <p class="usr-name-cell font-bold text-slate-900">${u.name}</p>
                        <p class="usr-email-cell text-[11px] text-slate-400">${u.email}</p>
                    </td>
                    <td class="py-3.5 px-6">
                        <select name="role" style="padding-right: 32px;" onchange="ajaxChangeRole(this, '/admin/users/${u.id}/role', '${csrf}')" class="text-xs font-medium rounded-lg border border-slate-200 bg-white py-1.5 px-3 text-slate-700 focus:ring-sky-500 focus:border-sky-500 min-w-[120px]">
                            <option value="admin">Admin</option>
                            <option value="doctor" selected>Doctor</option>
                            <option value="operator">Operator</option>
                            <option value="patient">Patient</option>
                        </select>
                    </td>
                    <td class="py-3.5 px-6 text-right">
                        <button type="button" onclick="openEditUser(${u.id}, '${u.name}', '${u.email}', '${u.role}')" class="font-medium text-sky-600 hover:underline">Настроить</button>
                    </td>
                </tr>
            `);
        }

        form.reset();
        document.getElementById('add-doctor-modal').classList.add('hidden');
        document.getElementById('add-doctor-modal').classList.remove('flex');
        showToast(data.message);
    } else {
        const err = await res.json();
        showToast(err.message || 'Ошибка при добавлении (возможно, такой email уже занят)');
    }
}
function toggleGuestChat() {
    const box = document.getElementById('chat-box');
    const fab = document.getElementById('chat-fab-btn');
    if (!box) return;

    if (box.classList.contains('hidden')) {
        box.classList.remove('hidden');
        box.classList.add('flex');
        if (fab) fab.style.setProperty('display', 'none', 'important');
        if (typeof window._loadGuestMsgs === 'function') window._loadGuestMsgs();
    } else {
        box.classList.add('hidden');
        box.classList.remove('flex');
        if (fab) fab.style.setProperty('display', 'flex', 'important');
    }
}

async function submitAddService(e, csrf) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());

    const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(payload)
    });

    if (res.ok) {
        const data = await res.json();
        const s = data.service;
        const srvTbody = document.getElementById('services-tbody');
        if (srvTbody) {
            srvTbody.insertAdjacentHTML('afterbegin', `
                <tr id="srv-row-${s.id}">
                    <td class="srv-name-cell py-4 px-6 font-medium text-slate-900">${s.name}</td>
                    <td class="srv-price-cell py-4 px-6 font-bold text-slate-900">${s.price}</td>
                    <td class="py-4 px-6 text-right space-x-3">
                        <button type="button" onclick="openEditService(${s.id}, '${s.name}', ${s.price_raw})" class="font-medium text-sky-600 hover:underline">Изменить</button>
                        <button type="button" onclick="ajaxDeleteRow(this, '/admin/services/${s.id}', '${csrf}')" class="text-red-500 hover:underline font-bold">✕</button>
                    </td>
                </tr>
            `);
        }
        form.reset();
        document.getElementById('add-service-modal').classList.add('hidden');
        document.getElementById('add-service-modal').classList.remove('flex');
        showToast(data.message);
    }

}
async function deleteUserFromModal(csrf) {
    const id = document.getElementById('edit-usr-id').value;
    if (!id) return;

    const res = await fetch('/admin/users/' + id, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
    });

    const data = await res.json();

    if (res.ok) {
        const row = document.getElementById('user-row-' + id);
        if (row) {
            row.style.transition = 'opacity 0.25s ease';
            row.style.opacity = '0';
            setTimeout(() => row.remove(), 250);
        }
        document.getElementById('edit-user-modal').classList.add('hidden');
        document.getElementById('edit-user-modal').classList.remove('flex');
        showToast(data.message || 'Пользователь удален');
    } else {
        showToast(data.message || 'Ошибка при удалении');
    }
    const docRow = document.querySelector(`tr[data-user-id="${id}"]`);
    if (docRow) {
        docRow.style.transition = 'opacity 0.25s ease';
        docRow.style.opacity = '0';
        setTimeout(() => docRow.remove(), 250);
    }
}
function selectBookingDate(btn, isoDate, labelDate) {
    activateStep(2);
    document.getElementById('selected-date-input').value = isoDate;
    document.getElementById('summary-date').innerText = labelDate;
    document.querySelectorAll('.date-btn').forEach(el => {
        el.classList.remove('bg-sky-600', 'text-white');
        el.classList.add('bg-slate-50', 'text-slate-700');
    });
    btn.classList.remove('bg-slate-50', 'text-slate-700');
    btn.classList.add('bg-sky-600', 'text-white');
}

function selectBookingTime(btn, timeVal, labelTime) {
    activateStep(3);
    document.getElementById('selected-time-input').value = timeVal;
    document.getElementById('summary-time').innerText = labelTime;
    document.querySelectorAll('.time-btn').forEach(el => {
        el.classList.remove('border-sky-500', 'bg-sky-50', 'text-sky-600');
        el.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
    });
    btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
    btn.classList.add('border-sky-500', 'bg-sky-50', 'text-sky-600');
}

function updateFee() {
    const sel = document.getElementById('service-select');
    const price = sel.options[sel.selectedIndex].getAttribute('data-price');
    if (price) document.getElementById('fee-display').innerText = price + ' ₽';
}

function openRecordModal(doctor, date, diagnosis, notes) {
    document.getElementById('rec-meta').innerText = doctor + ' • Прием от ' + date;
    document.getElementById('rec-diagnosis').innerText = diagnosis;
    document.getElementById('rec-notes').innerText = notes;
    const modal = document.getElementById('record-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function activateStep(stepNum) {
    document.querySelectorAll('.step-tab').forEach(el => {
        el.classList.remove('bg-sky-50', 'text-sky-600');
        el.classList.add('bg-slate-50', 'text-slate-700');
    });
    const activeTab = document.getElementById('step-tab-' + stepNum);
    if (activeTab) {
        activeTab.classList.remove('bg-slate-50', 'text-slate-700');
        activeTab.classList.add('bg-sky-50', 'text-sky-600');
    }
}
document.querySelectorAll('#sidebar-nav .nav-link').forEach(link => {
    link.addEventListener('click', function () {
        document.querySelectorAll('#sidebar-nav .nav-link').forEach(el => {
            el.classList.remove('bg-sky-50', 'text-sky-700');
            el.classList.add('text-slate-600', 'hover:bg-slate-50');
        });
        this.classList.remove('text-slate-600', 'hover:bg-slate-50');
        this.classList.add('bg-sky-50', 'text-sky-700');
    });
});
let isSendingGuest = false;
if (gForm) {
    gForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        if (isSendingGuest) return;

        const input = document.getElementById('guest-chat-input');
        const name = document.getElementById('guest-chat-name').value;
        const message = input.value.trim();
        if (!message) return;

        isSendingGuest = true;
        input.value = '';

        try {
            const res = await fetch(sendUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ sender_name: name, message: message })
            });
            if (res.ok) await loadGuestMsgs();
        } finally {
            isSendingGuest = false;
        }
    });
}
window.currentOpSessionId = document.getElementById('operator-chat-feed')?.dataset.session || null;

async function switchOperatorChat(sessionId, guestName) {
    window.currentOpSessionId = sessionId;

    document.querySelectorAll('.op-chat-item').forEach(el => {
        el.style.backgroundColor = '';
        el.style.borderLeft = '';
    });
    const activeItem = document.getElementById('chat-item-' + sessionId);
    if (activeItem) {
        activeItem.style.backgroundColor = '#F0F9FF';
        activeItem.style.borderLeft = '3px solid #0284C7';
    }

    const titleEl = document.getElementById('op-active-guest-name');
    if (titleEl) titleEl.innerText = guestName;
}

window.currentOpSessionId = document.getElementById('operator-chat-feed')?.dataset.session || null;

function renderOperatorMessages(list) {
    const opFeed = document.getElementById('operator-chat-feed');
    if (!opFeed) return;

    const prevCount = parseInt(opFeed.dataset.count || '0', 10);
    let html = '';
    list.forEach(msg => {
        const isOp = msg.sender_type === 'operator';
        html += `<div style="margin-bottom: 12px;" class="flex ${isOp ? 'justify-end' : 'justify-start'}">
            <div style="max-width: 70%;" class="px-4 py-3 rounded-2xl text-xs ${isOp ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'}">
                <div class="flex items-center justify-between gap-4 text-[10px] opacity-75 mb-1">
                    <span class="font-semibold">${msg.sender_name}</span>
                    <span>${msg.time}</span>
                </div>
                <p class="leading-relaxed break-words">${msg.message}</p>
            </div>
        </div>`;
    });
    opFeed.innerHTML = html;
    if (list.length !== prevCount) {
        opFeed.scrollTop = opFeed.scrollHeight;
        opFeed.dataset.count = list.length;
    }
}

async function pollOperatorMessages() {
    const opFeed = document.getElementById('operator-chat-feed');
    const activeId = window.currentOpSessionId || opFeed?.dataset.session;
    if (!activeId || !opFeed) return;

    const res = await fetch('/operator/chat/session/' + encodeURIComponent(activeId), {
        headers: { 'Accept': 'application/json' }
    });
    if (res.ok) renderOperatorMessages(await res.json());
}

async function sendOperatorReply(e) {
    e.preventDefault();
    const form = document.getElementById('op-reply-form');
    const input = document.getElementById('op-reply-input');
    const opFeed = document.getElementById('operator-chat-feed');
    if (!form || !input || !opFeed) return;

    if (form.dataset.sending === '1') return;

    const text = input.value.trim();
    const activeId = window.currentOpSessionId || opFeed.dataset.session;
    if (!text || !activeId) return;

    form.dataset.sending = '1';
    input.value = '';

    try {
        const res = await fetch(form.dataset.replyUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.dataset.csrf
            },
            body: JSON.stringify({ session_id: activeId, message: text })
        });
        if (res.ok) await pollOperatorMessages();
    } finally {
        form.dataset.sending = '0';
    }
}

async function switchOperatorChat(sessionId, guestName) {
    window.currentOpSessionId = sessionId;

    document.querySelectorAll('.op-chat-item').forEach(el => {
        el.style.backgroundColor = '';
        el.style.borderLeft = '';
    });
    const activeItem = document.getElementById('chat-item-' + sessionId);
    if (activeItem) {
        activeItem.style.backgroundColor = '#F0F9FF';
        activeItem.style.borderLeft = '3px solid #0284C7';
    }

    const titleEl = document.getElementById('op-active-guest-name');
    if (titleEl) titleEl.innerText = guestName;

    const opFeed = document.getElementById('operator-chat-feed');
    if (opFeed) {
        opFeed.dataset.session = sessionId;
        opFeed.dataset.count = '0';
    }

    await pollOperatorMessages();
}

if (document.getElementById('operator-chat-feed') && !window._opPollStarted) {
    window._opPollStarted = true;
    setInterval(pollOperatorMessages, 2000);
}

gForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (gForm.dataset.sending === '1') return;

    const input = document.getElementById('guest-chat-input');
    const nameInput = document.getElementById('guest-chat-name');
    const name = nameInput ? nameInput.value.trim() : '';
    const message = input.value.trim();
    if (!message) return;

    gForm.dataset.sending = '1';
    input.value = '';

    if (nameInput && nameInput.type !== 'hidden') {
        nameInput.readOnly = true;
        nameInput.style.display = 'none';
    }

    try {
        const res = await fetch(sendUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ sender_name: name, message: message })
        });
        if (res.ok) await loadGuestMsgs();
    } finally {
        gForm.dataset.sending = '0';
    }
});
async function loadSupportMessages() {
    const modal = document.getElementById('support-modal');
    const box = document.getElementById('chat-messages');
    if (!modal || !box) return;

    const res = await fetch(modal.dataset.fetchUrl, { headers: { 'Accept': 'application/json' } });
    if (!res.ok) return;
    const list = await res.json();

    let html = `<div style="margin-bottom: 12px; padding: 12px 16px;" class="bg-white rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed">${modal.dataset.greeting}</div>`;
    list.forEach(msg => {
        const isGuest = msg.sender_type === 'guest';
        html += `<div style="margin-bottom: 12px;" class="flex ${isGuest ? 'justify-end' : 'justify-start'}">
            <div style="padding: 12px 16px;" class="rounded-2xl max-w-[85%] leading-relaxed ${isGuest ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'}">
                <p class="text-[11px] opacity-80 mb-1 font-medium">${msg.sender_name}</p>
                <p class="break-words">${msg.message}</p>
            </div>
        </div>`;
    });
    box.innerHTML = html;
    box.scrollTop = box.scrollHeight;
}

function toggleChat() {
    const modal = document.getElementById('support-modal');
    if (!modal) return;
    modal.classList.toggle('hidden');
    modal.classList.toggle('flex');
    if (!modal.classList.contains('hidden')) {
        loadSupportMessages();
    }
}

async function sendSupportMessage(e) {
    e.preventDefault();
    const modal = document.getElementById('support-modal');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    if (!modal || !form || !input || form.dataset.sending === '1') return;

    const message = input.value.trim();
    if (!message) return;

    form.dataset.sending = '1';
    input.value = '';

    try {
        const res = await fetch(modal.dataset.sendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': modal.dataset.csrf
            },
            body: JSON.stringify({ sender_name: modal.dataset.sender, message: message })
        });
        if (res.ok) await loadSupportMessages();
    } finally {
        form.dataset.sending = '0';
    }
}

if (document.getElementById('support-modal') && !window._supportPollStarted) {
    window._supportPollStarted = true;
    setInterval(() => {
        const modal = document.getElementById('support-modal');
        if (modal && !modal.classList.contains('hidden')) loadSupportMessages();
    }, 3000);
}
function filterQueue(status) {
    document.querySelectorAll('.queue-row').forEach(row => {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
function openDoctorNotesModal(patient, date, diagnosis, notes) {
    document.getElementById('doc-note-meta').innerText = patient + ' • Визит от ' + date;
    document.getElementById('doc-note-diagnosis').innerText = diagnosis;
    document.getElementById('doc-note-text').innerText = notes;
    const modal = document.getElementById('doctor-notes-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
async function ajaxDoctorStatus(selectEl, id, url, csrf) {
    const status = selectEl.value;
    const res = await fetch(url, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ status: status })
    });
    const palette = {
        completed: { bg: '#ECFDF5', text: '#059669' },
        in_progress: { bg: '#F0F9FF', text: '#0284C7' },
        no_show: { bg: '#FEF2F2', text: '#DC2626' },
        scheduled: { bg: '#F1F5F9', text: '#334155' }
    };
    const c = palette[status] || palette.scheduled;
    selectEl.style.backgroundColor = c.bg;
    selectEl.style.color = c.text;
    if (res.ok) {
        const data = await res.json();
        showToast(data.message);

        if (status === 'completed' || status === 'no_show') {
            moveVisitToRecords(data.visit, status);
            updateCurrentVisitCard(data.next);
        } else {
            const row = document.getElementById('queue-row-' + id);
            if (row) row.dataset.status = status;
            selectEl.className = 'text-[11px] font-semibold rounded-lg pl-3 py-1.5 border-none focus:ring-sky-500 ' +
                (status === 'in_progress' ? 'bg-sky-50 text-sky-600' : 'bg-slate-100 text-slate-700');

            const schedItem = document.getElementById('sched-item-' + id);
            if (schedItem) {
                const box = schedItem.querySelector('.sched-card');
                const lbl = schedItem.querySelector('.sched-status');
                if (box) box.style.cssText = status === 'in_progress' ? 'background-color: #F0F9FF; border: 1px solid #E0F2FE;' : 'background-color: #F8FAFC; border: 1px solid #F1F5F9;';
                if (lbl) {
                    lbl.style.color = status === 'in_progress' ? '#0284C7' : '#334155';
                    lbl.innerText = status === 'in_progress' ? 'Идет прием' : 'Запланирован';
                }
            }
            if (status === 'in_progress' && data.current) {
                updateCurrentVisitCard(data.current);
            }
        }
    }
}
function filterDoctorRecords() {
    const q = (document.getElementById('records-search-input')?.value || '').toLowerCase().trim();
    const period = document.getElementById('records-period-filter')?.value || 'all';

    const now = new Date();
    const todayStr = now.toISOString().slice(0, 10);

    const weekAgo = new Date(now);
    weekAgo.setDate(now.getDate() - 7);
    const weekStr = weekAgo.toISOString().slice(0, 10);

    const monthAgo = new Date(now);
    monthAgo.setDate(now.getDate() - 30);
    const monthStr = monthAgo.toISOString().slice(0, 10);

    document.querySelectorAll('.doctor-record-row').forEach(row => {
        const patient = row.dataset.patient || '';
        const date = row.dataset.date || '';

        const matchPatient = !q || patient.includes(q);
        let matchPeriod = true;

        if (period === 'today') {
            matchPeriod = (date === todayStr);
        } else if (period === 'week') {
            matchPeriod = (date >= weekStr);
        } else if (period === 'month') {
            matchPeriod = (date >= monthStr);
        }

        row.style.display = (matchPatient && matchPeriod) ? '' : 'none';
    });
}

function viewDoctorNotesModal(id, patient, date) {
    const btn = document.getElementById('rec-btn-' + id);
    document.getElementById('view-note-meta').innerText = patient + ' • Визит от ' + date;
    document.getElementById('view-note-diagnosis').innerText = (btn && btn.dataset.diagnosis) ? btn.dataset.diagnosis : 'Диагноз не указан';
    document.getElementById('view-note-text').innerText = (btn && btn.dataset.notes) ? btn.dataset.notes : 'Клинические заметки отсутствуют.';

    const modal = document.getElementById('view-notes-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function editDoctorNotesModal(id, patient, date, updateUrl) {
    const btn = document.getElementById('rec-btn-' + id);
    const form = document.getElementById('edit-record-notes-form');
    if (!form) return;

    document.getElementById('edit-note-id').value = id;
    document.getElementById('edit-note-meta').innerText = patient + ' • Визит от ' + date;
    document.getElementById('edit-note-diagnosis').value = btn ? btn.dataset.diagnosis : '';
    document.getElementById('edit-note-text').value = btn ? btn.dataset.notes : '';
    form.dataset.url = updateUrl;

    const modal = document.getElementById('edit-notes-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

async function saveEditedRecordNotes(e, csrf) {
    e.preventDefault();
    const form = e.target;
    const id = document.getElementById('edit-note-id').value;
    const diagnosis = document.getElementById('edit-note-diagnosis').value;
    const notes = document.getElementById('edit-note-text').value;

    const res = await fetch(form.dataset.url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ diagnosis: diagnosis, notes: notes })
    });

    if (res.ok) {
        const btn = document.getElementById('rec-btn-' + id);
        if (btn) {
            btn.dataset.diagnosis = diagnosis;
            btn.dataset.notes = notes;
        }
        const modal = document.getElementById('edit-notes-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        showToast('Заключение обновлено');
    }
}
