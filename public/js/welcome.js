(function () {
    if (window._clinicWelcomeBound) return;
    window._clinicWelcomeBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'WELCOME';

    const GuestChat = {
        pollTimer: null,

        init() {
            const widget = document.getElementById('chat-widget');
            const box = document.getElementById('chat-box');
            const form = document.getElementById('guest-chat-form');

            if (!widget || !box) return;

            if (form) {
                form.addEventListener('submit', (e) => this.sendMessage(e));
            }

            if (!this.pollTimer) {
                this.pollTimer = setInterval(() => {
                    const currentBox = document.getElementById('chat-box');
                    if (currentBox && !currentBox.classList.contains('hidden')) {
                        this.loadMessages();
                    }
                }, 3000);
            }
        },

        toggle() {
            const box = document.getElementById('chat-box');
            const fab = document.getElementById('chat-fab-btn');
            if (!box) return;

            const isHidden = box.classList.contains('hidden');
            if (isHidden) {
                box.classList.add('clinic-modal-backdrop');
                box.classList.remove('hidden');
                box.classList.add('flex');
                if (fab) fab.style.setProperty('display', 'none', 'important');
                this.loadMessages();
                document.getElementById('guest-chat-input')?.focus();
            } else {
                box.classList.add('hidden');
                box.classList.remove('flex');
                if (fab) fab.style.setProperty('display', 'flex', 'important');
            }
        },

        async loadMessages() {
            const widget = document.getElementById('chat-widget');
            const feed = document.getElementById('guest-chat-messages');
            if (!widget || !feed) return;

            const res = await Api.request(widget.dataset.fetchUrl, { silentErrors: true }, MODULE);
            if (!res.ok || !Array.isArray(res.data)) return;

            const firstGuestMsg = res.data.find((m) => m.sender_type === 'guest');
            const nameInput = document.getElementById('guest-chat-name');
            if (firstGuestMsg && nameInput && nameInput.type !== 'hidden') {
                nameInput.value = firstGuestMsg.sender_name;
                nameInput.style.display = 'none';
            }

            feed.innerHTML = '';

            const welcomeMsg = document.createElement('div');
            welcomeMsg.style.cssText = 'margin-bottom: 12px; padding: 12px 16px;';
            welcomeMsg.className = 'bg-white rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed';
            welcomeMsg.textContent = 'Здравствуйте! Напишите, к какому врачу вы хотите записаться или задайте вопрос.';
            feed.appendChild(welcomeMsg);

            res.data.forEach((msg) => {
                const isGuest = msg.sender_type === 'guest';

                const row = document.createElement('div');
                row.style.marginBottom = '12px';
                row.className = `flex ${isGuest ? 'justify-end' : 'justify-start'}`;

                const bubble = document.createElement('div');
                bubble.style.padding = '12px 16px';
                bubble.className = `rounded-2xl max-w-[85%] leading-relaxed ${
                    isGuest ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'
                }`;

                const author = document.createElement('p');
                author.className = 'text-[11px] opacity-80 mb-1 font-medium';
                author.textContent = msg.sender_name || 'Посетитель';

                const body = document.createElement('p');
                body.className = 'break-words';
                body.textContent = msg.message || '';

                bubble.appendChild(author);
                bubble.appendChild(body);
                row.appendChild(bubble);
                feed.appendChild(row);
            });

            feed.scrollTop = feed.scrollHeight;
        },

        async sendMessage(e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            const widget = document.getElementById('chat-widget');
            const input = document.getElementById('guest-chat-input');
            const nameInput = document.getElementById('guest-chat-name');
            if (!widget || !input) return;

            const message = input.value.trim();
            if (!message) return;

            const senderName = (nameInput?.value || '').trim() || 'Посетитель';
            input.value = '';

            const res = await Api.request(widget.dataset.sendUrl, {
                method: 'POST',
                csrf: widget.dataset.csrf,
                preventDuplicate: true,
                lockKey: 'GUEST_CHAT_SEND',
                body: {
                    sender_name: senderName,
                    message
                }
            }, MODULE);

            if (res.ok) {
                await this.loadMessages();
            } else {
                input.value = message;
            }
        }
    };

    function openRoutePickerModal() {
        UI?.openModal('route-picker-modal');
    }

    function closeRoutePickerModal() {
        UI?.closeModal('route-picker-modal');
    }

    window.toggleGuestChat = () => GuestChat.toggle();
    window._loadGuestMsgs = () => GuestChat.loadMessages();
    window.openRoutePickerModal = openRoutePickerModal;
    window.closeRoutePickerModal = closeRoutePickerModal;

    document.addEventListener('DOMContentLoaded', () => {
        GuestChat.init();
        Log?.info(MODULE, 'Скрипт главной страницы запущен');
    });
})();
