<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'МедКеа Клиника') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between">
            <div>
                <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-100">
                    <a href="/" class="flex items-center space-x-3"><img src="{{ asset('icons/Clinic mark.svg') }}"
                            alt="МедКеа" class="w-8 h-8 shrink-0">
                        <div>
                            <span class="font-bold text-lg text-slate-900 block leading-none">МедКеа</span>
                            <span class="text-[10px] tracking-widest text-slate-400 uppercase mt-1 block">Клиника</span>
                        </div>
                    </a>
                </div>

                <nav id="sidebar-nav" class="p-4 space-y-1">
                    @if(auth()->user()->role === 'patient')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Кабинет
                            пациента</p>
                        <a href="{{ route('patient.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Мои записи</span>
                        </a>
                        <a href="#book"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/search icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Записаться к врачу</span>
                        </a>
                        <a href="#history"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Медкарта</span>
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Профиль</span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'doctor')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Рабочее место
                            врача</p>
                        <a href="{{ route('doctor.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Расписание на день</span>
                        </a>
                        <a href="#queue"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Очередь пациентов</span>
                        </a>
                        <a href="#queue"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Карты пациентов</span>
                        </a>
                    @endif
                    @if(auth()->user()->role === 'operator')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Регистратура
                        </p>
                        <a href="{{ route('operator.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('operator.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Все записи клиники</span>
                        </a>
                        <a href="{{ route('operator.chat') }}"
                            class="nav-link flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('operator.chat') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                                <span>Онлайн-чат</span>
                            </div>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-sky-100 text-sky-700">
                                {{ \App\Models\ChatMessage::distinct('session_id')->count('session_id') }}
                            </span>
                        </a>
                    @endif

                    @if(auth()->user()->role !== 'operator')
                        <div id="support-modal"
                            class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
                            <div
                                class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col">
                                <div class="bg-sky-600 text-white px-5 py-4 flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-sm">Чат с поддержкой</p>
                                        <p class="text-[11px] text-sky-100">Оператор клиники на связи</p>
                                    </div>
                                    <button type="button" onclick="toggleChat()"
                                        class="text-sky-100 hover:text-white font-bold">✕</button>
                                </div>

                                <div id="chat-messages" class="p-4 h-72 overflow-y-auto space-y-3 bg-slate-50 text-xs">
                                </div>

                                <form id="chat-form" class="p-4 bg-white border-t border-slate-100 flex items-center gap-3">
                                    <input id="chat-input" type="text" placeholder="Опишите ваш вопрос..." required
                                        class="flex-1 text-xs rounded-xl border-slate-200 px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                                    <button type="submit"
                                        class="px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-xl hover:bg-sky-700 shrink-0 transition">
                                        Отправить
                                    </button>
                                </form>
                            </div>
                        </div>

                        <script>
                            const supportModal = document.getElementById('support-modal');
                            const chatMessages = document.getElementById('chat-messages');
                            const chatForm = document.getElementById('chat-form');

                            function toggleChat() {
                                supportModal.classList.toggle('hidden');
                                supportModal.classList.toggle('flex');
                                if (!supportModal.classList.contains('hidden')) loadChatMessages();
                            }

                            supportModal.addEventListener('click', function (e) {
                                if (e.target === supportModal) toggleChat();
                            });

                            function renderMessages(list) {
                                let html = '<div style="margin-bottom: 12px;" class="bg-white p-4 rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed">Здравствуйте, {{ auth()->user()->name }}! Напишите ваш вопрос оператору.</div>';
                                list.forEach(msg => {
                                    const isGuest = msg.sender_type === 'guest';
                                    html += `<div style="margin-bottom: 12px;" class="flex ${isGuest ? 'justify-end' : 'justify-start'}">
                                                    <div class="px-4 py-3 rounded-2xl max-w-[85%] leading-relaxed ${isGuest ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'}">
                                                        <p class="text-[11px] opacity-80 mb-1 font-medium">${msg.sender_name}</p>
                                                        <p class="break-words">${msg.message}</p>
                                                    </div>
                                                </div>`;
                                });
                                chatMessages.innerHTML = html;
                                chatMessages.scrollTop = chatMessages.scrollHeight;
                            }

                            async function loadChatMessages() {
                                const res = await fetch('{{ route('chat.fetch') }}', { headers: { 'Accept': 'application/json' } });
                                if (res.ok) renderMessages(await res.json());
                            }

                            chatForm.addEventListener('submit', async function (e) {
                                e.preventDefault();
                                const input = document.getElementById('chat-input');
                                const message = input.value.trim();
                                if (!message) return;
                                input.value = '';
                                const res = await fetch('{{ route('chat.send') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ sender_name: @json(auth()->user()->name . ' (' . auth()->user()->role . ')'), message: message })
                                });
                                if (res.ok) await loadChatMessages();
                            });

                            setInterval(() => { if (!supportModal.classList.contains('hidden')) loadChatMessages(); }, 3000);
                        </script>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">
                            Администрирование</p>
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Обзор клиники</span>
                        </a>
                        <a href="#doctors"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Врачи</span>
                        </a>
                        <a href="#services"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Услуги и цены</span>
                        </a>
                        <a href="#users"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Роли пользователей</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-4 space-y-4">
                @if(auth()->user()->role !== 'operator')
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <p class="text-xs font-bold text-slate-900">Нужна помощь?</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Есть вопросы по работе системы?</p>
                        <button type="button" onclick="toggleChat()"
                            class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-sky-600 hover:underline">
                            <span>Связаться с поддержкой</span>
                            <img src="{{ asset('icons/arrow-up-right.svg') }}" alt="" class="w-3 h-3">
                        </button>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium text-slate-600 hover:text-red-600 rounded-lg hover:bg-slate-50">
                            <img src="{{ asset('icons/logout icon.svg') }}" alt="" class="w-4 h-4 opacity-75">
                            <span>Выйти из системы</span>
                        </button>
                    </form>
                </div>
            </div>

        </aside>
        <div class="flex-1 min-w-0 flex flex-col">
            <header
                class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 sm:px-8 gap-4">
                <h1 class="text-lg font-semibold text-slate-800 truncate">@yield('title', 'Панель управления')</h1>

                <div
                    class="hidden md:flex items-center bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 w-72">
                    <img src="{{ asset('icons/search icon.svg') }}" alt="" class="w-4 h-4 opacity-50 mr-2">
                    <input type="text" placeholder="Поиск по системе..." onfocus="this.placeholder = ''"
                        onblur="if(this.value === '') this.placeholder = 'Поиск по системе...'"
                        class="bg-transparent border-none text-xs text-slate-700 placeholder-slate-400 focus:ring-0 w-full p-0">
                </div>

                <div class="flex items-center gap-5 shrink-0">
                    <button type="button"
                        class="relative p-1.5 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-50">
                        <img src="{{ asset('icons/bell icon.svg') }}" alt="Уведомления" class="w-5 h-5">
                        <span class="absolute top-1 right-1 w-2 h-2 bg-sky-600 rounded-full"></span>
                    </button>

                    <div class="flex items-center gap-3 shrink-0">
                        <div class="text-left">
                            <div class="text-sm font-medium text-slate-900 whitespace-nowrap">{{ auth()->user()->name }}
                            </div>
                            <div class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</div>
                        </div>
                    </div>

                </div>
            </header>

            <main class="p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
<script src="{{ asset('js/clinic.js') }}"></script>
</html>