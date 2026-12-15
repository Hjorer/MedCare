<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Все специалисты — МедКеа Поликлиника</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-select.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    @php
        $isPatient = auth()->check() && auth()->user()->role === 'patient';
        $allServices = \App\Models\Service::all()->groupBy('specialty_id');
    @endphp

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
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
                <a href="{{ url('/') }}" class="hover:text-sky-600">На главную</a>
                <a href="{{ route('doctors.index') }}" class="text-sky-600 font-semibold">Специалисты</a>
                <a href="{{ route('specialties.index') }}" class="hover:text-sky-600">Направления</a>
            </nav>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">
                        Личный кабинет
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-sky-600">Войти</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">
                        Регистрация
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-12 page-animate-in">
        <div
            style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 32px;">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Наши специалисты</h1>
                <p class="text-sm text-slate-500 mt-1">Выберите врача по специальности, услуге или фамилии для
                    онлайн-записи.</p>
            </div>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px;">
                <input type="text" id="pub-doc-search" oninput="filterPublicDoctors()" autocomplete="off"
                    placeholder="Поиск по врачу, специальности или услуге..." onfocus="this.placeholder=''"
                    onblur="if(this.value==='') this.placeholder='Поиск по врачу, специальности или услуге...'"
                    style="min-width: 290px;"
                    class="rounded-xl border-slate-200 bg-white text-xs py-2.5 px-3.5 text-slate-700 focus:ring-sky-500 focus:border-sky-500">

                <div style="min-width: 220px;">
                    <select id="pub-doc-spec" onchange="filterPublicDoctors()">
                        <option value="all">Все специальности</option>
                        @foreach($specialties as $spec)
                            <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div id="pub-doctors-grid" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px;">
            @foreach($doctors as $doc)
                @php
                    $specServices = ($allServices[$doc->specialty_id] ?? collect())->pluck('name')->implode(' ');
                    $docBookHref = $isPatient
                        ? route('patient.dashboard', ['doctor_id' => $doc->id]) . '#book'
                        : (auth()->check() ? route('dashboard') : route('login'));
                @endphp
                <div class="pub-doc-card bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-sky-300 transition"
                    data-name="{{ mb_strtolower($doc->user->name) }}" data-spec="{{ $doc->specialty_id }}"
                    data-spec-name="{{ mb_strtolower($doc->specialty->name) }}"
                    data-services="{{ mb_strtolower($specServices) }}">
                    <div>
                        <div
                            class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100">
                            <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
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
                                    <button type="button"
                                        onclick="showToast('Записаться на приём могут только пациенты', 'error')"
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
                </div>
            @endforeach
        </div>

        <p id="pub-doc-empty" class="hidden py-12 text-center text-sm text-slate-400">
            Специалисты по вашему запросу не найдены.
        </p>
    </main>

    <script src="{{ asset('js/clinic.js') }}"></script>
    <script src="{{ asset('js/custom-select.js') }}"></script>
    <script src="{{ asset('js/doctors-list.js') }}"></script>
</body>

</html>