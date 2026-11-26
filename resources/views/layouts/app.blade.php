<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'МедКеа Клиника') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between">
            <div>
                <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-100">
                    <div
                        class="w-8 h-8 shrink-0 bg-sky-600 rounded-lg flex items-center justify-center text-white font-bold">
                        +</div>
                    <div>
                        <span class="font-bold text-lg text-slate-900 block leading-none">МедКеа</span>
                        <span class="text-[10px] tracking-widest text-slate-400 uppercase mt-1 block">Клиника</span>
                    </div>
                </div>


                <nav id="sidebar-nav" class="p-4 space-y-1">
                    @if(auth()->user()->role === 'patient')
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Кабинет пациента
                        </p>
                        <a href="{{ route('patient.dashboard') }}"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">Мои
                            записи</a>
                        <a href="#book"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Записаться
                            к врачу</a>
                        <a href="#history"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Медкарта</a>
                    @endif

                    @if(auth()->user()->role === 'doctor')
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Рабочее место
                            врача</p>
                        <a href="{{ route('doctor.dashboard') }}"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">Расписание
                            на день</a>
                        <a href="#queue"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Очередь
                            пациентов</a>
                    @endif

                    @if(auth()->user()->role === 'operator')
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Регистратура</p>
                        <a href="{{ route('operator.dashboard') }}"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('operator.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            Все записи клиники
                        </a>
                        <a href="{{ route('operator.chat') }}"
                            class="nav-link flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('operator.chat') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span>Онлайн-чат</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-sky-100 text-sky-700">
                                {{ \App\Models\ChatMessage::distinct('session_id')->count('session_id') }}
                            </span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Администрирование
                        </p>
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg bg-sky-50 text-sky-700">Обзор
                            клиники</a>
                        <a href="#doctors"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Врачи</a>
                        <a href="#services"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Услуги
                            и цены</a>
                        <a href="#users"
                            class="nav-link flex items-center px-3 py-2 text-sm font-medium rounded-lg text-slate-600 hover:bg-slate-50">Роли
                            пользователей</a>
                    @endif
                </nav>

            </div>

            <div class="p-4 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-3 py-2 text-sm font-medium text-slate-600 hover:text-red-600 rounded-lg hover:bg-slate-50">
                        Выйти из системы
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 sm:px-8">
                <h1 class="text-lg font-semibold text-slate-800 truncate">@yield('title', 'Панель управления')</h1>
                <div class="flex items-center gap-3 shrink-0 ml-4">
                    <div class="text-right">
                        <div class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</div>
                    </div>
                </div>
            </header>


            <main class="p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
    <script>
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
    </script>
</body>

</body>

</html>