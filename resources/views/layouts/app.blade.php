<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'МедКеа Поликника') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/operator-chat.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-select.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-date.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased" data-auth-id="{{ auth()->id() }}">
    <div id="sidebar-mobile-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-2xs lg:hidden">
    </div>

    <div class="min-h-screen flex">
        <aside id="app-sidebar" class="shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between">
            <div>
                <div class="h-16 flex items-center justify-between px-6 border-b border-slate-100">
                    <a href="/" class="flex items-center space-x-3">
                        <img src="{{ asset('icons/Clinic mark.svg') }}" alt="МедКеа" class="w-8 h-8 shrink-0">
                        <div>
                            <span class="font-bold text-lg text-slate-900 block leading-none">МедКеа</span>
                            <span
                                class="text-[10px] tracking-widest text-slate-400 uppercase mt-1 block">Поликника</span>
                        </div>
                    </a>
                </div>

                <nav id="sidebar-nav" class="p-4 space-y-1">
                    @if(auth()->user()->role === 'patient')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Кабинет
                            пациента</p>
                        <a href="{{ route('patient.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('patient.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Мои записи</span>
                        </a>
                        <a href="{{ route('patient.dashboard') }}#book"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/search icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Записаться к врачу</span>
                        </a>
                        <a href="{{ route('patient.dashboard') }}#history"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Медкарта</span>
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('profile.edit') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Профиль</span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'doctor')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Рабочее место
                            врача</p>
                        <a href="{{ route('doctor.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('doctor.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Расписание на день</span>
                        </a>
                        <a href="{{ route('doctor.dashboard') }}#queue"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Очередь пациентов</span>
                        </a>
                        <a href="{{ route('doctor.records') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('doctor.records') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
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

                    @if(auth()->user()->role === 'admin')
                        <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">
                            Администрирование</p>
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                            <span>Обзор клиники</span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}#doctors"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Врачи</span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}#services"
                            class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">
                            <img src="{{ asset('icons/file icon.svg') }}" alt="" class="w-4 h-4 opacity-70">
                            <span>Услуги и цены</span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}#users"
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
                            class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-sky-600 hover:underline cursor-pointer">
                            <span>Связаться с поддержкой</span>
                            <img src="{{ asset('icons/↗.svg') }}" alt="" class="w-3 h-3">
                        </button>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium text-slate-600 hover:text-red-600 rounded-lg hover:bg-slate-50 cursor-pointer">
                            <img src="{{ asset('icons/logout icon.svg') }}" alt="" class="w-4 h-4 opacity-75">
                            <span>Выйти из системы</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="flex-1 min-w-0 flex flex-col w-full">
            <header style="z-index: 40; background-color: #ffffff;"
                class="h-16 border-b border-slate-200 flex items-center justify-between px-6 sm:px-8 gap-4 sticky top-0 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="sidebar-toggle-btn" title="Скрыть / показать меню"
                        class="p-2 text-slate-500 hover:text-sky-600 hover:bg-slate-100 rounded-lg transition cursor-pointer shrink-0">
                        <svg id="sidebar-toggle-icon" class="w-5 h-5 transition-transform duration-300" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                    </button>
                    <h1 id="app-header-title" class="text-lg font-semibold text-slate-800 truncate">
                        @yield('title', 'Панель управления')
                    </h1>
                </div>

                <div class="flex items-center gap-5 shrink-0">
                    <button type="button"
                        class="relative p-1.5 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-50">
                        <img src="{{ asset('icons/bell icon.svg') }}" alt="Уведомления" class="w-5 h-5">
                        <span class="absolute top-1 right-1 w-2 h-2 bg-sky-600 rounded-full"></span>
                    </button>
                    <div class="flex items-center gap-3 shrink-0">
                        <div id="header-user-avatar" style="width: 36px; height: 36px;"
                            class="rounded-full bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-50">
                            @endif
                        </div>
                    </div>
                    @php
                        $roleNames = [
                            'patient' => 'Пациент',
                            'doctor' => 'Врач',
                            'operator' => 'Оператор',
                            'admin' => 'Администратор',
                        ];
                    @endphp

                    <div class="flex items-center gap-3 shrink-0">
                        <div class="text-left">
                            <div class="text-sm font-medium text-slate-900 whitespace-nowrap">{{ auth()->user()->name }}
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $roleNames[auth()->user()->role] ?? auth()->user()->role }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="app-main" class="p-6 sm:p-8 max-w-7xl w-full mx-auto page-animate-in">
                @yield('content')
            </main>
        </div>
    </div>
    @if(auth()->user()->role !== 'operator')
        <div id="support-modal" data-fetch-url="{{ route('chat.fetch') }}" data-send-url="{{ route('chat.send') }}"
            data-csrf="{{ csrf_token() }}"
            data-sender="{{ auth()->user()->name . ' (' . ($roleNames[auth()->user()->role] ?? auth()->user()->role) . ')' }}"
            data-greeting="Здравствуйте, {{ auth()->user()->name }}! Напишите ваш вопрос оператору."
            style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
            class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
            <div style="width: 100%; max-width: 420px;"
                class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
                <div class="bg-sky-600 text-white px-5 py-4 flex items-center justify-between shrink-0">
                    <div>
                        <p class="font-bold text-sm">Чат с поддержкой</p>
                        <p class="text-[11px] text-sky-100">Оператор клиники на связи</p>
                    </div>
                    <button type="button" onclick="toggleChat()"
                        style="outline: none; border: none; background: transparent;"
                        class="text-white hover:text-sky-100 font-bold cursor-pointer">✕</button>
                </div>

                <div id="chat-messages" style="height: 280px; overflow-y: auto;" class="p-4 bg-slate-50 text-xs"></div>

                <form id="chat-form" onsubmit="sendSupportMessage(event)" autocomplete="off" novalidate
                    style="display: flex !important; flex-direction: row !important; align-items: center; gap: 10px; padding: 14px;"
                    class="bg-white border-t border-slate-100 shrink-0">
                    <input id="chat-input" type="text" autocomplete="off" placeholder="Опишите ваш вопрос..."
                        style="flex: 1 1 auto; min-width: 0; width: auto;"
                        class="text-xs rounded-xl border-slate-200 px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                    <button type="submit" style="outline: none; flex: 0 0 auto; white-space: nowrap;"
                        class="px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-xl hover:bg-sky-700 transition cursor-pointer">
                        Отправить
                    </button>
                </form>
            </div>
        </div>
    @endif
    <script src="{{ asset('js/clinic.js') }}"></script>
    <script src="{{ asset('js/custom-select.js') }}"></script>
    <script src="{{ asset('js/custom-date.js') }}"></script>
    @stack('scripts')
</body>