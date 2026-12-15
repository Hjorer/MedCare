(function () {
    if (window.ClinicCore) return;

    window.CLINIC_DEBUG = true;

    const ClinicLog = {
        _time() {
            const now = new Date();
            const isoDate = now.toLocaleDateString('ru-RU');
            const time = now.toLocaleTimeString('ru-RU', { hour12: false });
            const ms = String(now.getMilliseconds()).padStart(3, '0');
            return `${isoDate} ${time}.${ms}`;
        },
        info(mod, msg, data = null) {
            if (!window.CLINIC_DEBUG) return;
            const p = `%c[${this._time()}] [${mod.toUpperCase()}]`;
            const s = 'color: #0284C7; font-weight: bold;';
            data !== null ? console.log(p, s, msg, data) : console.log(p, s, msg);
        },
        success(mod, msg, data = null) {
            if (!window.CLINIC_DEBUG) return;
            const p = `%c[${this._time()}] [${mod.toUpperCase()}] ✓`;
            const s = 'color: #059669; font-weight: bold;';
            data !== null ? console.log(p, s, msg, data) : console.log(p, s, msg);
        },
        warn(mod, msg, data = null) {
            if (!window.CLINIC_DEBUG) return;
            const p = `%c[${this._time()}] [${mod.toUpperCase()}] ⚠`;
            const s = 'color: #D97706; font-weight: bold;';
            data !== null ? console.warn(p, s, msg, data) : console.warn(p, s, msg);
        },
        error(mod, msg, ctx = {}) {
            const timestamp = this._time();
            const p = `%c[${timestamp}] [${mod.toUpperCase()}] ✖ ОШИБКА:`;
            const s = 'color: #DC2626; font-weight: bold; background: #FEF2F2; padding: 2px 6px; border-radius: 4px;';
            console.groupCollapsed(p, s, msg);
            console.log('%cКогда:%c ' + timestamp, 'font-weight:bold;color:#475569;', 'color:#0F172A;');
            console.log('%cГде (модуль / страница):%c ' + mod + ' → ' + window.location.pathname, 'font-weight:bold;color:#475569;', 'color:#0F172A;');
            if (ctx.method || ctx.url) {
                console.log('%cЗапрос:%c ' + (ctx.method || '') + ' ' + (ctx.url || ''), 'font-weight:bold;color:#475569;', 'color:#0284C7;');
            }
            if (ctx.status) {
                console.log('%cHTTP Статус:%c ' + ctx.status, 'font-weight:bold;color:#475569;', 'color:#DC2626;font-weight:bold;');
            }
            if (ctx.response && typeof ctx.response === 'object') {
                if (ctx.response.message) {
                    console.log('%cПричина (Backend):%c ' + ctx.response.message, 'font-weight:bold;color:#475569;', 'color:#DC2626;');
                }
                if (ctx.response.exception) {
                    console.log('%cИсключение:%c ' + ctx.response.exception, 'font-weight:bold;color:#475569;', 'color:#7C3AED;');
                }
                if (ctx.response.file) {
                    console.log('%cФайл и строка (PHP):%c ' + ctx.response.file + ':' + (ctx.response.line || '?'), 'font-weight:bold;color:#475569;', 'color:#B45309;');
                }
                if (ctx.response.errors) {
                    console.log('%cОшибки валидации:%c', 'font-weight:bold;color:#475569;', ctx.response.errors);
                }
            }
            console.log('%cПолный контекст:%c', 'font-weight:bold;color:#475569;', ctx);
            console.trace('Стек вызова (JS):');
            console.groupEnd();
        }
    };
    const _activeRequests = new Set();

    const ClinicApi = {
        getCsrf(el = null) {
            return (
                el?.querySelector?.('input[name="_token"]')?.value ||
                el?.dataset?.csrf ||
                document.querySelector('meta[name="csrf-token"]')?.content ||
                ''
            );
        },

        escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },

        async request(url, options = {}, mod = 'API') {
            const method = (options.method || 'GET').toUpperCase();
            const lockKey = options.lockKey || `${method}:${url}`;

            if (options.preventDuplicate && _activeRequests.has(lockKey)) {
                ClinicLog.warn(mod, `Дубль запроса заблокирован: ${lockKey}`);
                return { ok: false, aborted: true, status: 0, data: null };
            }

            if (options.preventDuplicate) _activeRequests.add(lockKey);

            const isFormData = options.body instanceof FormData;
            const fetchOptions = {
                ...options,
                method,
                cache: options.cache || 'no-store'
            };

            const headers = {
                'Accept': options.accept || 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(options.headers || {})
            };

            if (method !== 'GET') {
                headers['X-CSRF-TOKEN'] = options.csrf || this.getCsrf();
                if (!isFormData && fetchOptions.body && typeof fetchOptions.body === 'object') {
                    headers['Content-Type'] = 'application/json';
                    fetchOptions.body = JSON.stringify(fetchOptions.body);
                }
            }

            fetchOptions.headers = headers;
            ClinicLog.info(mod, `${method} → ${url}`);

            try {
                const response = await fetch(url, fetchOptions);
                const contentType = response.headers.get('content-type') || '';
                const isJson = contentType.includes('application/json');
                const data = isJson ? await response.json() : await response.text();

                if (!response.ok) {
                    this.handleHttpError(response.status, data, url, mod, options.silentErrors);
                    return { ok: false, status: response.status, data, response };
                }

                ClinicLog.success(mod, `${method} ${response.status} ← ${url}`);
                return { ok: true, status: response.status, data, response };
            } catch (err) {
                ClinicLog.error(mod, 'Сетевой сбой или ошибка ответа', { url, method, error: err });
                if (!options.silentErrors) {
                    ClinicUI.toast('Ошибка соединения с сервером.', 'error');
                }
                return { ok: false, status: 0, data: null, error: err };
            } finally {
                if (options.preventDuplicate) _activeRequests.delete(lockKey);
            }
        },

        handleHttpError(status, data, url, mod, silent = false, method = '') {
            const msg = (typeof data === 'object' && data?.message) ? data.message : null;
            ClinicLog.error(mod, `HTTP ${status} на ${url}`, { status, method, url, response: data });

            if (silent) return;

            if (status === 419) {
                ClinicUI.toast('Сессия истекла. Обновляем страницу...', 'warning');
                setTimeout(() => window.location.reload(), 1400);
            } else if (status === 401) {
                ClinicUI.toast('Требуется авторизация.', 'warning');
            } else if (status === 403) {
                ClinicUI.toast(msg || 'Доступ запрещён.', 'error');
            } else if (status === 422) {
                ClinicUI.toast(msg || 'Проверьте правильность заполнения полей.', 'error');
            } else if (status === 404) {
                ClinicUI.toast('Запись не найдена (404).', 'error');
            } else if (status >= 500) {
                ClinicUI.toast('Ошибка сервера (500). Подробности в консоли F12.', 'error');
            } else {
                ClinicUI.toast(msg || `Ошибка запроса (${status})`, 'error');
            }
        }
    };

    const ClinicUI = {
        toast(text, type = 'success') {
            let toast = document.getElementById('clinic-toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'clinic-toast';
                toast.style.cssText =
                    'position:fixed;bottom:24px;right:24px;z-index:100;padding:12px 18px;border-radius:12px;' +
                    'font-size:12px;font-weight:600;box-shadow:0 12px 28px rgba(15,23,42,0.18);' +
                    'transition:opacity 0.25s ease, transform 0.25s ease;transform:translateY(8px);opacity:0;display:flex;align-items:center;gap:8px;';
                document.body.appendChild(toast);
            }

            const themes = {
                success: { bg: '#0F172A', color: '#FFFFFF', icon: '✓' },
                error: { bg: '#DC2626', color: '#FFFFFF', icon: '✕' },
                warning: { bg: '#D97706', color: '#FFFFFF', icon: '⚠' },
                info: { bg: '#0284C7', color: '#FFFFFF', icon: 'ℹ' }
            };
            const t = themes[type] || themes.success;

            toast.style.backgroundColor = t.bg;
            toast.style.color = t.color;
            toast.textContent = `${t.icon} ${text}`;

            requestAnimationFrame(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateY(0)';
            });

            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(8px)';
            }, type === 'error' ? 4000 : 2600);
        },

        clearFormErrors(form) {
            if (!form) return;
            form.querySelectorAll('.field-error-active').forEach(el => el.classList.remove('field-error-active'));
            form.querySelectorAll('.clinic-dynamic-error').forEach(el => el.remove());
            form.querySelectorAll('[id$="-error"], [id^="err-"]').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
        },

        showFormErrors(form, errors) {
            if (!form || !errors) return;
            this.clearFormErrors(form);

            Object.entries(errors).forEach(([field, messages]) => {
                const msg = Array.isArray(messages) ? messages[0] : String(messages);
                const input = form.querySelector(`[name="${field}"]`) || form.querySelector(`#${field}`);
                const customWrap = input?.nextElementSibling?.matches?.('.med-select-wrap, .med-date-wrap')
                    ? input.nextElementSibling
                    : null;

                const visualTarget = customWrap?.querySelector('button') || input;
                if (visualTarget) visualTarget.classList.add('field-error-active');

                const target = form.querySelector(`#profile-${field}-error`) || form.querySelector(`#err-${field}`);
                if (target) {
                    target.textContent = msg;
                    target.classList.remove('hidden');
                } else if (customWrap || input) {
                    const p = document.createElement('p');
                    p.className = 'clinic-error-msg clinic-dynamic-error';
                    p.textContent = msg;
                    (customWrap || input).insertAdjacentElement('afterend', p);
                }
            });
        },

        openModal(modalId) {
            const modal = typeof modalId === 'string' ? document.getElementById(modalId) : modalId;
            if (!modal) {
                ClinicLog.warn('UI', `Модальное окно не найдено: ${modalId}`);
                return;
            }
            modal.classList.add('clinic-modal-backdrop');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        },

        closeModal(modalId) {
            const modal = typeof modalId === 'string' ? document.getElementById(modalId) : modalId;
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        },

        scrollToSection(hash) {
            if (!hash || hash.length <= 1) return false;
            const target = document.querySelector(hash);
            if (!target) return false;

            const topPos = target.getBoundingClientRect().top + window.scrollY - 88;
            window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
            target.classList.remove('section-highlight');
            void target.offsetWidth;
            target.classList.add('section-highlight');
            return true;
        }
    };

    window.showToast = (text, type = 'success') => ClinicUI.toast(text, type);

    const ClinicSidebar = {
        STORAGE_KEY: 'medcare_sidebar_collapsed',

        init() {
            const sidebar = document.getElementById('app-sidebar');
            if (!sidebar) return;

            if (localStorage.getItem(this.STORAGE_KEY) === '1' && window.innerWidth >= 1024) {
                document.body.classList.add('sidebar-collapsed');
            }
            this.syncToggleIcon();

            document.addEventListener('click', (e) => {
                if (e.target.closest('#sidebar-toggle-btn')) {
                    this.toggle();
                    return;
                }
                if (e.target.closest('#sidebar-mobile-backdrop')) {
                    this.closeMobile();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) this.closeMobile();
            });
        },

        toggle() {
            if (window.innerWidth < 1024) {
                const isOpen = document.body.classList.toggle('sidebar-mobile-open');
                document.getElementById('sidebar-mobile-backdrop')?.classList.toggle('hidden', !isOpen);
            } else {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(this.STORAGE_KEY, collapsed ? '1' : '0');
                this.syncToggleIcon();
            }
        },

        closeMobile() {
            document.body.classList.remove('sidebar-mobile-open');
            document.getElementById('sidebar-mobile-backdrop')?.classList.add('hidden');
        },

        syncToggleIcon() {
            const icon = document.getElementById('sidebar-toggle-icon');
            if (!icon) return;
            icon.style.transform = document.body.classList.contains('sidebar-collapsed') ? 'rotate(180deg)' : 'rotate(0deg)';
        },

        setActiveLink(targetUrl) {
            const urlObj = new URL(targetUrl, window.location.origin);
            document.querySelectorAll('#sidebar-nav .nav-link').forEach((link) => {
                const linkUrl = new URL(link.getAttribute('href') || '', window.location.origin);
                const isMatch = linkUrl.pathname === urlObj.pathname && (linkUrl.hash || '') === (urlObj.hash || '');
                link.classList.toggle('bg-sky-50', isMatch);
                link.classList.toggle('text-sky-700', isMatch);
                link.classList.toggle('text-slate-600', !isMatch);
                link.classList.toggle('hover:bg-slate-50', !isMatch);
            });
        }
    };

    const ClinicRouter = {
        init() {
            if (window.location.hash) {
                setTimeout(() => ClinicUI.scrollToSection(window.location.hash), 120);
            }

            document.addEventListener('click', async (e) => {
                const link = e.target.closest('a');
                if (!link) return;

                if (
                    link.target === '_blank' ||
                    link.hasAttribute('download') ||
                    link.classList.contains('doctor-open-visit') ||
                    link.classList.contains('op-page-link') ||
                    e.metaKey || e.ctrlKey || e.shiftKey
                ) {
                    return;
                }

                const rawHref = link.getAttribute('href') || '';
                if (!rawHref || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) return;
                if (rawHref === '#') {
                    e.preventDefault();
                    return;
                }

                const targetUrl = new URL(rawHref, window.location.origin);
                if (targetUrl.origin !== window.location.origin) return;

                if (targetUrl.pathname === window.location.pathname) {
                    e.preventDefault();
                    ClinicSidebar.closeMobile();

                    if (targetUrl.hash && targetUrl.hash.length > 1) {
                        ClinicUI.scrollToSection(targetUrl.hash);
                        window.history.pushState({ pjax: true }, '', targetUrl.href);
                    } else {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        window.history.pushState({ pjax: true }, '', targetUrl.pathname);
                    }

                    if (link.closest('#sidebar-nav')) {
                        ClinicSidebar.setActiveLink(targetUrl.href);
                    }
                    return;
                }

                if (document.getElementById('app-main') && link.closest('#sidebar-nav')) {
                    e.preventDefault();
                    ClinicSidebar.closeMobile();
                    await this.navigate(targetUrl.href, true);
                }
            });

            window.addEventListener('popstate', async () => {
                if (document.getElementById('app-main')) {
                    await this.navigate(window.location.href, false);
                }
            });
        },

        async navigate(url, pushHistory = true) {
            const mainEl = document.getElementById('app-main');
            const titleEl = document.getElementById('app-header-title');
            if (!mainEl) {
                window.location.href = url;
                return;
            }

            mainEl.style.opacity = '0.45';
            mainEl.style.transition = 'opacity 0.15s ease';

            const res = await ClinicApi.request(url, {
                accept: 'text/html',
                preventDuplicate: true,
                lockKey: `PJAX:${url}`
            }, 'ROUTER');

            if (!res.ok || typeof res.data !== 'string') {
                mainEl.style.opacity = '1';
                window.location.href = url;
                return;
            }

            const doc = new DOMParser().parseFromString(res.data, 'text/html');
            const nextMain = doc.getElementById('app-main');
            if (!nextMain) {
                window.location.href = url;
                return;
            }

            mainEl.innerHTML = nextMain.innerHTML;
            mainEl.style.opacity = '1';
            mainEl.classList.remove('page-animate-in');
            void mainEl.offsetWidth;
            mainEl.classList.add('page-animate-in');

            const nextTitle = doc.getElementById('app-header-title');
            if (titleEl && nextTitle) titleEl.textContent = nextTitle.textContent;
            document.title = doc.title || document.title;

            const pageScripts = doc.querySelectorAll('script[data-page-script]');
            for (const s of pageScripts) {
                const src = s.getAttribute('src');
                if (src && !document.querySelector(`script[src="${src}"]`)) {
                    await new Promise((resolve) => {
                        const scriptTag = document.createElement('script');
                        scriptTag.src = src;
                        scriptTag.setAttribute('data-page-script', '1');
                        scriptTag.onload = resolve;
                        scriptTag.onerror = resolve;
                        document.body.appendChild(scriptTag);
                    });
                }
            }

            document.dispatchEvent(new CustomEvent('clinic:page-loaded', { detail: { url } }));
            if (pushHistory) window.history.pushState({ pjax: true }, '', url);
            ClinicSidebar.setActiveLink(url);

            const parsed = new URL(url, window.location.origin);
            if (parsed.hash && parsed.hash.length > 1) {
                setTimeout(() => ClinicUI.scrollToSection(parsed.hash), 80);
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    };

    const SupportChat = {
        pollTimer: null,

        init() {
            if (!document.getElementById('support-modal')) return;
            if (!this.pollTimer) {
                this.pollTimer = setInterval(() => {
                    const m = document.getElementById('support-modal');
                    if (m && !m.classList.contains('hidden')) this.loadMessages();
                }, 3000);
            }
        },

        toggle() {
            const modal = document.getElementById('support-modal');
            if (!modal) return;
            modal.classList.add('clinic-modal-backdrop');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
            if (!modal.classList.contains('hidden')) {
                this.loadMessages();
                document.getElementById('chat-input')?.focus();
            }
        },

        async loadMessages() {
            const modal = document.getElementById('support-modal');
            const box = document.getElementById('chat-messages');
            if (!modal || !box) return;

            const res = await ClinicApi.request(modal.dataset.fetchUrl, { silentErrors: true }, 'SUPPORT-CHAT');
            if (!res.ok || !Array.isArray(res.data)) return;

            box.innerHTML = '';

            const greet = document.createElement('div');
            greet.style.cssText = 'margin-bottom: 12px; padding: 12px 16px;';
            greet.className = 'bg-white rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed';
            greet.textContent = modal.dataset.greeting || 'Здравствуйте!';
            box.appendChild(greet);

            res.data.forEach((msg) => {
                const isGuest = msg.sender_type === 'guest';
                const row = document.createElement('div');
                row.style.marginBottom = '12px';
                row.className = `flex ${isGuest ? 'justify-end' : 'justify-start'}`;

                const bubble = document.createElement('div');
                bubble.style.padding = '12px 16px';
                bubble.className = `rounded-2xl max-w-[85%] leading-relaxed ${isGuest ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'
                    }`;

                const author = document.createElement('p');
                author.className = 'text-[11px] opacity-80 mb-1 font-medium';
                author.textContent = msg.sender_name || '';

                const body = document.createElement('p');
                body.className = 'break-words';
                body.textContent = msg.message || '';

                bubble.appendChild(author);
                bubble.appendChild(body);
                row.appendChild(bubble);
                box.appendChild(row);
            });

            box.scrollTop = box.scrollHeight;
        },

        async sendMessage(e) {
            e.preventDefault();
            const modal = document.getElementById('support-modal');
            const input = document.getElementById('chat-input');
            if (!modal || !input) return;

            const message = input.value.trim();
            if (!message) return;

            input.value = '';
            const res = await ClinicApi.request(modal.dataset.sendUrl, {
                method: 'POST',
                csrf: modal.dataset.csrf,
                preventDuplicate: true,
                lockKey: 'SUPPORT_SEND',
                body: { sender_name: modal.dataset.sender, message }
            }, 'SUPPORT-CHAT');

            if (res.ok) {
                await this.loadMessages();
            } else {
                input.value = message;
            }
        }
    };

    window.toggleChat = () => SupportChat.toggle();
    window.sendSupportMessage = (e) => SupportChat.sendMessage(e);

    window.addEventListener('error', (event) => {
        ClinicLog.error('WINDOW-RUNTIME', event.message, {
            file: event.filename,
            line: event.lineno,
            col: event.colno
        });
    });
    document.addEventListener('focusin', (e) => {
        const el = e.target;
        if ((el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement) && el.placeholder) {
            if (!el.dataset.origPlaceholder) {
                el.dataset.origPlaceholder = el.placeholder;
            }
            el.placeholder = '';
        }
    });

    document.addEventListener('focusout', (e) => {
        const el = e.target;
        if ((el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement) && el.dataset.origPlaceholder) {
            if (el.value === '') {
                el.placeholder = el.dataset.origPlaceholder;
            }
        }
    });
    window.ClinicCore = {
        Log: ClinicLog,
        Api: ClinicApi,
        UI: ClinicUI,
        Sidebar: ClinicSidebar,
        Router: ClinicRouter
    };

    document.addEventListener('DOMContentLoaded', () => {
        ClinicSidebar.init();
        ClinicRouter.init();
        SupportChat.init();
        ClinicLog.success('CORE', 'Ядро МедКеа успешно запущено');
    });
})();

