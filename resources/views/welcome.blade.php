<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>МедКеа Поликлиника</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-select.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carousel.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    @php
        $isPatient = auth()->check() && auth()->user()->role === 'patient';
        $bookHref = $isPatient
            ? route('patient.dashboard') . '#book'
            : (auth()->check() ? route('dashboard') : route('login'));
    @endphp

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3">
                <div
                    class="w-8 h-8 bg-sky-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                    <img src="{{ asset('icons/Clinic mark.svg') }}" alt="МедКеа" class="w-8 h-8 shrink-0">
                </div>
                <div>
                    <span class="font-bold text-lg text-slate-900 block leading-none">МедКеа</span>
                    <span class="text-[10px] tracking-widest text-slate-400 uppercase">Поликлиника</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-600">
                <a href="{{ route('doctors.index') }}" class="hover:text-sky-600">Специалисты</a>
                <a href="{{ route('specialties.index') }}" class="hover:text-sky-600">Направления</a>
                <a href="#doctors" class="hover:text-sky-600">Наши врачи</a>
                <a href="#contacts" class="hover:text-sky-600">Контакты</a>
            </nav>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">Личный
                        кабинет</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-sky-600">Войти</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">Регистрация</a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="bg-emerald-600 text-white text-center py-3 px-4 text-sm font-medium">
            {{ session('status') }}
        </div>
    @endif

    <section class="bg-sky-50/50 pt-12 pb-16 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="text-xs font-semibold tracking-wider text-sky-600 uppercase">Персональная забота •
                        Спокойствие за здоровье</span>
                    <h1 class="text-4xl sm:text-5xl font-bold text-slate-900 leading-tight">
                        Ваше здоровье <br>в надежных руках.
                    </h1>
                    <p class="text-base text-slate-600 max-w-xl leading-relaxed">
                        Опытные специалисты и внимательный подход. Удобная онлайн-запись на прием в подходящее для вас
                        время без очередей.
                    </p>
                    <div class="pt-2">
                        @if($isPatient)
                            <a href="{{ route('patient.dashboard') }}#book"
                                class="inline-flex items-center justify-center px-6 py-3 bg-sky-600 text-white font-medium text-sm rounded-lg hover:bg-sky-700 shadow-sm w-auto h-auto">
                                Записаться на прием →
                            </a>
                        @elseif(auth()->check())
                            <button type="button" onclick="showToast('Записаться на приём могут только пациенты', 'error')"
                                class="inline-flex items-center justify-center px-6 py-3 bg-sky-600 text-white font-medium text-sm rounded-lg hover:bg-sky-700 shadow-sm w-auto h-auto cursor-pointer">
                                Записаться на прием →
                            </button>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center justify-center px-6 py-3 bg-sky-600 text-white font-medium text-sm rounded-lg hover:bg-sky-700 shadow-sm w-auto h-auto">
                                Записаться на прием →
                            </a>
                        @endif
                    </div>
                    <div class="flex items-center space-x-6 pt-2 text-xs text-slate-500 font-medium">
                        <span class="flex items-center"><span class="text-emerald-500 mr-1.5">✓</span> Опытные
                            специалисты</span>
                        <span class="flex items-center"><span class="text-emerald-500 mr-1.5">✓</span> Запись день в
                            день</span>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div
                        class="w-full h-80 bg-slate-200 rounded-2xl border border-slate-300 flex flex-col items-center justify-center text-slate-400">
                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white p-4 rounded-xl shadow-md border border-slate-100">
                        <div class="flex text-amber-400 text-xs mb-1">★★★★★</div>
                        <div class="text-xs font-bold text-slate-900">4.9/5 на основе 1 200+ отзывов</div>
                    </div>
                </div>
            </div>

            <form action="{{ route('doctors.index') }}" method="GET"
                class="mt-14 bg-white p-3 rounded-xl shadow-sm border border-slate-200 grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5 flex items-center px-3 border-b md:border-b-0 md:border-r border-slate-100">
                    <input type="text" name="q" autocomplete="off"
                        placeholder="Поиск врача, специальности или услуги..." onfocus="this.placeholder=''"
                        onblur="if(this.value==='') this.placeholder='Поиск врача, специальности или услуги...'"
                        class="w-full text-sm border-none focus:ring-0 text-slate-700 placeholder-slate-400">
                </div>
                <div class="md:col-span-3 flex items-center px-2 border-b md:border-b-0 md:border-r border-slate-100">
                    <select name="spec" class="w-full text-sm border-none focus:ring-0 text-slate-700 bg-transparent">
                        <option value="all">Все специальности</option>
                        @foreach(\App\Models\Specialty::all() as $spec)
                            <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex items-center px-2">
                    <select name="period" class="w-full text-sm border-none focus:ring-0 text-slate-700 bg-transparent">
                        <option value="week">На этой неделе</option>
                        <option value="today">Сегодня</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full h-full py-2.5 px-4 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 cursor-pointer">
                        Найти врача
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section id="specialties" class="py-12 max-w-7xl mx-auto px-6">
        @php
            $allSpecialties = \App\Models\Specialty::all();
            $specIcons = [
                1 => 'cardiology.svg',
                2 => 'therapy.svg',
                3 => 'dentistry.svg',
                4 => 'pediatrics.svg',
            ];
        @endphp
        <div id="medical-specialty">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Забота на каждом этапе жизни</h2>
                    <p class="text-sm text-slate-500 mt-1">Выберите нужное медицинское направление</p>
                </div>
                <div class="flex items-center gap-3">
                    @if($allSpecialties->count() > 4)
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="scrollClinicCarousel('home-specialties-carousel', -1)"
                                title="Назад"
                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-300 text-slate-600 hover:text-sky-600 flex items-center justify-center transition cursor-pointer">
                                ‹
                            </button>
                            <button type="button" onclick="scrollClinicCarousel('home-specialties-carousel', 1)"
                                title="Вперёд"
                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-300 text-slate-600 hover:text-sky-600 flex items-center justify-center transition cursor-pointer">
                                ›
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div id="medical">
            <div id="home-specialties-carousel" data-carousel-mode="paged" data-per-page="4"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($allSpecialties as $spec)
                    @php $iconFile = $specIcons[$spec->id] ?? 'Clinic mark.svg'; @endphp
                    <a href="{{ route('specialties.index') }}#spec-{{ $spec->id }}" data-paged-item
                        class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-300 transition group">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-10 h-10 rounded-lg bg-sky-50 flex items-center justify-center">
                                <img src="{{ asset('icons/' . $iconFile) }}" alt="{{ $spec->name }}" class="w-5 h-5">
                            </div>
                            <img src="{{ asset('icons/arrow-up-right.svg') }}" alt=""
                                class="w-4 h-4 opacity-40 group-hover:opacity-100">
                        </div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-sky-600">{{ $spec->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $spec->description ?? 'Диагностика и лечение по направлению ' . mb_strtolower($spec->name) }}
                        </p>
                    </a>
                @endforeach
            </div>
            <div id="home-specialties-carousel-dots" class="med-carousel-dots"></div>
        </div>
    </section>

    <section id="doctors" class="py-12 max-w-7xl mx-auto px-6">
        <div class="flex items-end justify-between mb-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Специалисты, которым доверяют</h2>
                <p class="text-sm text-slate-500 mt-1">Познакомьтесь с ведущими врачами нашей клиники</p>
            </div>
        </div>

        <div id="home-doctors-carousel" data-carousel-mode="focus" class="med-focus-carousel">
            @foreach($doctors as $doc)
                @php
                    $docBookHref = $isPatient
                        ? route('patient.dashboard', ['doctor_id' => $doc->id]) . '#book'
                        : (auth()->check() ? route('dashboard') : route('login'));
                @endphp
                <div class="med-focus-card bg-white rounded-xl border border-slate-200 overflow-hidden cursor-pointer">
                    <div
                        class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100 overflow-hidden">
                        @if($doc->user->avatar_url)
                            <img src="{{ $doc->user->avatar_url }}" alt="{{ $doc->user->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900 text-base">{{ $doc->user->name }}</h3>
                        <p class="text-xs font-medium text-sky-600 mt-0.5">{{ $doc->specialty->name }}</p>
                        <div
                            class="flex items-center justify-between text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                            <span>Стаж {{ $doc->experience_years ?? 12 }} лет</span>
                            <span><span class="text-amber-400">★</span> 4.9 (128 отзывов)</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-3">
                            @if($isPatient)
                                <a href="{{ route('patient.dashboard', ['doctor_id' => $doc->id]) . '#book' }}"
                                    class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition">
                                    Записаться
                                </a>
                            @elseif(auth()->check())
                                <button type="button" onclick="showToast('Записаться на приём могут только пациенты', 'error')"
                                    class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition cursor-pointer">
                                    Записаться
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition">
                                    Записаться
                                </a>
                            @endif
                            <a href="{{ route('specialties.index') }}#spec-{{ $doc->specialty_id }}"
                                class="text-xs font-medium text-sky-600 hover:underline">
                                Подробнее →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="home-doctors-carousel-dots" class="med-carousel-dots"></div>
    </section>
    <section id="contacts" class="py-12 max-w-7xl mx-auto px-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="text-2xl font-bold text-slate-900">Качественная медицина ближе, чем кажется.</h2>
                <p class="text-sm text-slate-500">Современное оборудование, внимательный персонал и комфортная
                    атмосфера.</p>
                <button type="button" onclick="openRoutePickerModal()"
                    class="inline-block px-4 py-2 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 cursor-pointer">
                    Построить маршрут
                </button>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Адрес</span>
                    <p class="text-sm font-semibold text-slate-900 mt-1">ул. Республики, д. 24</p>
                    <p class="text-xs text-slate-500">г. Тюмень, 625000</p>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Телефон и почта</span>
                    <p class="text-sm font-semibold text-slate-900 mt-1">+7 (3452) 55-01-24</p>
                    <p class="text-xs text-slate-500">info@medcare-clinic.ru</p>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Режим работы</span>
                    <p class="text-sm font-semibold text-slate-900 mt-1">Пн–Пт: 08:00 – 20:00</p>
                    <p class="text-xs text-slate-500">Сб: 09:00 – 15:00</p>
                </div>
                <div class="sm:col-span-3 bg-slate-50 p-3 rounded-lg text-xs text-slate-500">
                    При экстренных состояниях, угрожающих жизни, немедленно звоните по номеру 103 или 112.
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white mt-8">
        <div
            class="max-w-7xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
            <div class="flex items-center space-x-2 mb-4 sm:mb-0">
                <span class="font-bold text-slate-900">+ МедКеа Поликлиника</span>
                <span>• Забота о вашем здоровье</span>
            </div>
            <div class="flex space-x-6">
                <a href="{{ url('/privacy-policy-404') }}" class="hover:text-slate-900">Политика конфиденциальности</a>
                <a href="{{ url('/terms-of-use-404') }}" class="hover:text-slate-900">Пользовательское соглашение</a>
                <span>© 2026 МедКеа Поликлиника</span>
            </div>
        </div>
    </footer>

    <div id="route-picker-modal" style="z-index: 60;"
        class="hidden fixed inset-0 items-center justify-center p-4 bg-slate-900/50">
        <div style="width: 100%; max-width: 420px; padding: 28px;"
            class="bg-white rounded-2xl shadow-2xl border border-slate-200">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; padding-bottom: 16px; margin-bottom: 20px;"
                class="border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Построить маршрут</h3>
                </div>
                <button type="button" onclick="closeRoutePickerModal()"
                    class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 font-bold cursor-pointer">✕</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;" class="text-xs">
                <a href="https://yandex.ru/map" target="_blank" rel="noopener noreferrer"
                    onclick="closeRoutePickerModal()" style="padding: 16px 18px;"
                    class="group w-full flex items-center justify-between rounded-xl border border-slate-200 hover:border-sky-300 hover:bg-sky-50/40 transition">
                    <div>
                        <p class="font-bold text-slate-900 text-sm group-hover:text-sky-600 transition">Яндекс Карты</p>
                        <p class="text-xs text-slate-500 mt-1">Открыть навигатор и проложить путь</p>
                    </div>
                    <span
                        class="w-9 h-9 rounded-lg bg-slate-100 text-slate-400 group-hover:bg-sky-100 group-hover:text-sky-600 flex items-center justify-center transition shrink-0"
                        style="width: 36px; height: 36px;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </a>

                <a href="https://2gis.ru" target="_blank" rel="noopener noreferrer" onclick="closeRoutePickerModal()"
                    style="padding: 16px 18px;"
                    class="group w-full flex items-center justify-between rounded-xl border border-slate-200 hover:border-sky-300 hover:bg-sky-50/40 transition">
                    <div>
                        <p class="font-bold text-slate-900 text-sm group-hover:text-sky-600 transition">2ГИС</p>
                        <p class="text-xs text-slate-500 mt-1">Входы, парковки и общественный транспорт</p>
                    </div>
                    <span
                        class="w-9 h-9 rounded-lg bg-slate-100 text-slate-400 group-hover:bg-sky-100 group-hover:text-sky-600 flex items-center justify-center transition shrink-0"
                        style="width: 36px; height: 36px;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>


    @if(!auth()->check() || auth()->user()->role === 'patient')
        <div id="chat-widget" data-fetch-url="{{ route('chat.fetch') }}" data-send-url="{{ route('chat.send') }}"
            data-csrf="{{ csrf_token() }}" style="position: fixed; bottom: 24px; right: 24px; z-index: 50;">
            <div id="chat-box" style="margin-bottom: 16px; width: 350px;"
                class="hidden bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex-col">
                <div class="bg-sky-600 text-white px-5 py-4 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-sm">Онлайн-регистратура</p>
                        <p class="text-[11px] text-sky-100">Оператор на связи • Ответим за минуту</p>
                    </div>
                    <button type="button" onclick="toggleGuestChat()"
                        style="outline: none; border: none; background: transparent;"
                        class="text-white hover:text-sky-100 font-bold text-base cursor-pointer">✕</button>
                </div>

                <div id="guest-chat-messages" style="height: 280px; padding: 16px;"
                    class="overflow-y-auto bg-slate-50 text-xs">
                    <div style="margin-bottom: 12px; padding: 12px 16px;"
                        class="bg-white rounded-2xl border border-slate-200 text-slate-700 max-w-[85%] leading-relaxed">
                        Здравствуйте! Напишите, к какому врачу вы хотите записаться или задайте вопрос.
                    </div>
                </div>
                <form id="guest-chat-form" autocomplete="off" novalidate style="padding: 14px;"
                    class="bg-white border-t border-slate-100">
                    @guest
                        <input id="guest-chat-name" type="text" autocomplete="off" placeholder="Ваше имя (необязательно)"
                            onfocus="this.placeholder=''"
                            onblur="if(this.value==='') this.placeholder='Ваше имя (необязательно)'"
                            style="margin-bottom: 10px; padding: 8px 12px;"
                            class="w-full text-xs rounded-xl border-slate-200 focus:ring-sky-500 focus:border-sky-500 block">
                    @else
                        <input id="guest-chat-name" type="hidden" value="{{ auth()->user()->name }}">
                    @endguest
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input id="guest-chat-input" type="text" autocomplete="off" placeholder="Введите сообщение..."
                            onfocus="this.placeholder=''"
                            onblur="if(this.value==='') this.placeholder='Введите сообщение...'" style="padding: 8px 12px;"
                            class="flex-1 min-w-0 text-xs rounded-xl border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                        <button type="submit" style="padding: 8px 14px;"
                            class="bg-sky-600 text-white text-xs font-semibold rounded-xl hover:bg-sky-700 shrink-0 cursor-pointer">➤</button>
                    </div>
                </form>
            </div>
            <button type="button" id="chat-fab-btn" onclick="toggleGuestChat()"
                style="padding: 14px 20px; outline: none; border: none;"
                class="chat-fab-btn flex items-center gap-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-full shadow-lg font-semibold text-sm cursor-pointer">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <span>Чат с оператором</span>
            </button>
        </div>
    @endif

    <script src="{{ asset('js/clinic.js') }}"></script>
    <script src="{{ asset('js/custom-select.js') }}"></script>
    <script src="{{ asset('js/carousel.js') }}"></script>
    <script src="{{ asset('js/welcome.js') }}"></script>
</body>

</html>