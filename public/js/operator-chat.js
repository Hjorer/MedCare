(function () {
    if (window._clinicOperatorChatBound) return;
    window._clinicOperatorChatBound = true;

    const { Log, Api, UI } = window.ClinicCore || {};
    const MODULE = 'OPERATOR-CHAT';

    window.currentOpSessionId = document.getElementById('operator-chat-feed')?.dataset.session || null;

    function opFormatNow() {
        return new Date().toLocaleTimeString('ru-RU', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function createMessageBubble(senderName, timeText, messageText, isOperator) {
        const row = document.createElement('div');
        row.style.marginBottom = '12px';
        row.className = `flex ${isOperator ? 'justify-end' : 'justify-start'}`;

        const bubble = document.createElement('div');
        bubble.style.maxWidth = '70%';
        bubble.className = `px-4 py-3 rounded-2xl text-xs ${
            isOperator ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'
        }`;

        const header = document.createElement('div');
        header.className = 'flex items-center justify-between gap-4 text-[10px] opacity-75 mb-1';

        const authorSpan = document.createElement('span');
        authorSpan.className = 'font-semibold';
        authorSpan.textContent = senderName || (isOperator ? 'Оператор Регистратуры' : 'Посетитель');

        const timeSpan = document.createElement('span');
        timeSpan.textContent = timeText || '';

        const body = document.createElement('p');
        body.className = 'leading-relaxed break-words';
        body.textContent = messageText || '';

        header.appendChild(authorSpan);
        header.appendChild(timeSpan);
        bubble.appendChild(header);
        bubble.appendChild(body);
        row.appendChild(bubble);

        return row;
    }

    function renderOperatorMessages(list, forceScroll = false) {
        const opFeed = document.getElementById('operator-chat-feed');
        if (!opFeed || !Array.isArray(list)) return;

        const prevCount = parseInt(opFeed.dataset.count || '0', 10);
        opFeed.innerHTML = '';

        list.forEach((msg) => {
            const isOp = msg.sender_type === 'operator';
            const timeVal = msg.time || msg.created_at_formatted || '';
            opFeed.appendChild(createMessageBubble(msg.sender_name, timeVal, msg.message, isOp));
        });

        opFeed.dataset.count = String(list.length);

        if (forceScroll || list.length !== prevCount) {
            opFeed.scrollTop = opFeed.scrollHeight;
        }
    }

    async function pollOperatorMessages(forceScroll = false) {
        const opFeed = document.getElementById('operator-chat-feed');
        const activeId = window.currentOpSessionId || opFeed?.dataset.session;
        if (!activeId || !opFeed || window._opSendingReply) return;

        const res = await Api.request('/operator/chat/session/' + encodeURIComponent(activeId), {
            silentErrors: true
        }, MODULE);

        if (!res.ok) return;

        const currentActive = window.currentOpSessionId || opFeed.dataset.session;
        if (currentActive !== activeId) return;

        const list = Array.isArray(res.data) ? res.data : (res.data?.messages || res.data?.data || []);
        renderOperatorMessages(list, forceScroll);
    }

    async function switchOperatorChat(sessionId, guestName = 'Посетитель') {
        if (!sessionId) return;
        window.currentOpSessionId = sessionId;

        document.querySelectorAll('.op-chat-item').forEach((el) => {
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

        const idEl = document.getElementById('op-active-guest-id');
        if (idEl) idEl.innerText = '#' + String(sessionId).substring(0, 6);

        const opFeed = document.getElementById('operator-chat-feed');
        if (opFeed) {
            opFeed.dataset.session = sessionId;
            opFeed.dataset.count = '0';
            opFeed.innerHTML = '';
        }

        await pollOperatorMessages(true);
    }

    async function sendOperatorReply(e) {
        e.preventDefault();
        const form = document.getElementById('op-reply-form');
        const input = document.getElementById('op-reply-input');
        const opFeed = document.getElementById('operator-chat-feed');
        if (!form || !input || !opFeed) return;

        const text = input.value.trim();
        const activeId = window.currentOpSessionId || opFeed.dataset.session;
        if (!text || !activeId) return;

        const timeNow = opFormatNow();
        const tempNode = createMessageBubble('Оператор Регистратуры', timeNow, text, true);

        opFeed.appendChild(tempNode);
        opFeed.dataset.count = String(parseInt(opFeed.dataset.count || '0', 10) + 1);
        opFeed.scrollTop = opFeed.scrollHeight;

        const chatItem = document.getElementById('chat-item-' + activeId);
        if (chatItem) {
            const preview = chatItem.querySelector('p');
            const timeSpan = chatItem.querySelector('span.shrink-0');
            if (preview) preview.textContent = text;
            if (timeSpan) timeSpan.textContent = timeNow;
        }

        input.value = '';
        input.focus();
        window._opSendingReply = true;

        try {
            const res = await Api.request(form.dataset.replyUrl, {
                method: 'POST',
                csrf: form.dataset.csrf || Api.getCsrf(form),
                preventDuplicate: true,
                lockKey: `OP_REPLY:${activeId}`,
                body: { session_id: activeId, message: text }
            }, MODULE);

            if (!res.ok) {
                tempNode.remove();
                opFeed.dataset.count = String(Math.max(0, parseInt(opFeed.dataset.count || '1', 10) - 1));
                input.value = text;
            }
        } finally {
            window._opSendingReply = false;
        }
    }

    async function ajaxDeleteChat(btn, url, csrf, sessionId) {
        const item = document.getElementById('chat-item-' + sessionId);
        const nextItem = item?.nextElementSibling?.classList.contains('op-chat-item')
            ? item.nextElementSibling
            : item?.previousElementSibling?.classList.contains('op-chat-item')
                ? item.previousElementSibling
                : null;

        btn.disabled = true;

        try {
            const res = await Api.request(url, {
                method: 'DELETE',
                csrf: csrf || Api.getCsrf(),
                preventDuplicate: true,
                lockKey: `OP_DEL_CHAT:${sessionId}`
            }, MODULE);

            if (!res.ok) {
                btn.disabled = false;
                return;
            }

            const activeIdSpan = document.getElementById('op-active-guest-id');
            const feed = document.getElementById('operator-chat-feed');
            const shortId = '#' + String(sessionId).substring(0, 6);

            const isDeletedActive =
                window.currentOpSessionId === sessionId ||
                (activeIdSpan && activeIdSpan.textContent.trim() === shortId) ||
                (feed && feed.dataset.session === sessionId);

            if (item) {
                item.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
                item.style.opacity = '0';
                item.style.transform = 'translateX(-10px)';
                setTimeout(() => item.remove(), 200);
            }

            setTimeout(async () => {
                const remainingItems = document.querySelectorAll('.op-chat-item');
                const counterTitle = document.querySelector('h3');
                if (counterTitle && counterTitle.textContent.includes('Диалоги')) {
                    counterTitle.textContent = `Диалоги (${remainingItems.length})`;
                }

                if (isDeletedActive) {
                    const targetItem = nextItem || remainingItems[0] || null;
                    if (!targetItem) {
                        window.currentOpSessionId = null;
                        location.reload();
                        return;
                    }

                    const nextSessionId = targetItem.id.replace('chat-item-', '');
                    const nextGuestName = targetItem.querySelector('.font-bold')?.textContent.trim() || 'Посетитель';
                    await switchOperatorChat(nextSessionId, nextGuestName);
                }

                UI?.toast('Диалог удален', 'info');
            }, 210);
        } catch (err) {
            Log?.error(MODULE, 'Ошибка при удалении чата', err);
            btn.disabled = false;
        }
    }

    document.addEventListener('clinic:page-loaded', () => {
        const feed = document.getElementById('operator-chat-feed');
        if (feed) {
            window.currentOpSessionId = feed.dataset.session || null;
            feed.scrollTop = feed.scrollHeight;
        }
    });

    if (!window._opPollStarted) {
        window._opPollStarted = true;
        setInterval(() => {
            if (document.getElementById('operator-chat-feed')) {
                pollOperatorMessages(false);
            }
        }, 2000);
    }

    window.switchOperatorChat = switchOperatorChat;
    window.sendOperatorReply = sendOperatorReply;
    window.ajaxDeleteChat = ajaxDeleteChat;

    Log?.info(MODULE, 'Модуль чата оператора загружен');
})();
