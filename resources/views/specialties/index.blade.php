<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Направления клиники — МедКеа Поликлиника</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    @php
        $isPatient = auth()->check() && auth()->user()->role === 'patient';
        $allServices = \App\Models\Service::all()->groupBy('specialty_id');
        $specIcons = [
            1 => 'cardiology.svg',
            2 => 'therapy.svg',
            3 => 'dentistry.svg',
            4 => 'pediatrics.svg',
        ];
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
                <a href="{{ route('doctors.index') }}" class="hover:text-sky-600">Специалисты</a>
                <a href="{{ route('specialties.index') }}" class="text-sky-600 font-semibold">Направления</a>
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
        <div style="margin-bottom: 32px;">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Медицинские направления</h1>
            <p class="text-sm text-slate-500 mt-1">Подробное описание отделений поликлиники и профильные специалисты.
            </p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 32px;">
            @foreach($specialties as $spec)
                @php
                    $trackId = 'spec-carousel-' . $spec->id;
                    $iconFile = $specIcons[$spec->id] ?? 'Clinic mark.svg';
                    $specServices = $allServices[$spec->id] ?? collect();
                @endphp

                <section id="spec-{{ $spec->id }}"
                    style="display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 28px; align-items: stretch; padding: 28px;"
                    class="bg-white rounded-2xl border border-slate-200">

                    <div style="padding: 24px;"
                        class="flex flex-col justify-between bg-slate-50/70 rounded-xl border border-slate-100">
                        <div>
                            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                                <div style="width: 44px; height: 44px; flex-shrink: 0;"
                                    class="rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-center">
                                    <img src="{{ asset('icons/' . $iconFile) }}" alt="{{ $spec->name }}" class="w-5 h-5">
                                </div>
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-sky-600 block">
                                        Отделение клиники
                                    </span>
                                    <h2 class="text-xl font-bold text-slate-900 mt-0.5">{{ $spec->name }}</h2>
                                </div>
                            </div>

                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $spec->description ?? 'Современная диагностика, профилактика и комплексное лечение заболеваний по направлению «' . $spec->name . '» с применением принципов доказательной медицины и индивидуального подхода к каждому пациенту.' }}
                            </p>
                        </div>

                        @if($specServices->isNotEmpty())
                            <div style="margin-top: 24px; padding-top: 18px;" class="border-t border-slate-200/80">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">
                                    Основные услуги отделения
                                </p>
                                <ul style="display: flex; flex-direction: column; gap: 10px;" class="text-xs text-slate-700">
                                    @foreach($specServices as $srv)
                                        <li style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                                            <span style="display: flex; align-items: center; gap: 8px;">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                                                <span>{{ $srv->name }}</span>
                                            </span>
                                            <span class="font-bold text-slate-900 shrink-0">
                                                {{ number_format($srv->price, 0, ',', ' ') }} ₽
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-between">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <span class="text-xs font-bold text-slate-700">
                                Специалисты ({{ $spec->doctors->count() }})
                            </span>
                            @if($spec->doctors->count() > 1)
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <button type="button" onclick="scrollClinicCarousel('{{ $trackId }}', -1)"
                                        style="width: 32px; height: 32px;" title="Предыдущий врач"
                                        class="rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-300 text-slate-600 hover:text-sky-600 flex items-center justify-center transition cursor-pointer">
                                        ‹
                                    </button>
                                    <button type="button" onclick="scrollClinicCarousel('{{ $trackId }}', 1)"
                                        style="width: 32px; height: 32px;" title="Следующий врач"
                                        class="rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-300 text-slate-600 hover:text-sky-600 flex items-center justify-center transition cursor-pointer">
                                        ›
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if($spec->doctors->isNotEmpty())
                            <div id="{{ $trackId }}"
                                style="display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none;"
                                class="rounded-xl border border-slate-200 bg-white">
                                @foreach($spec->doctors as $doc)
                                    @php
                                        $docBookHref = $isPatient
                                            ? route('patient.dashboard', ['doctor_id' => $doc->id]) . '#book'
                                            : (auth()->check() ? route('dashboard') : route('login'));
                                        $years = (int) ($doc->experience_years ?? 12);
                                        $rem10 = $years % 10;
                                        $rem100 = $years % 100;
                                        $yearWord = ($rem10 === 1 && $rem100 !== 11)
                                            ? 'год'
                                            : (($rem10 >= 2 && $rem10 <= 4 && ($rem100 < 10 || $rem100 >= 20)) ? 'года' : 'лет');
                                    @endphp
                                    <div data-carousel-card
                                        style="min-width: 100%; width: 100%; flex: 0 0 100%; scroll-snap-align: start;"
                                        class="overflow-hidden">
                                        <div
                                            class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100">
                                            <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <div class="p-5">
                                            <h3 class="font-bold text-slate-900 text-base">{{ $doc->user->name }}</h3>
                                            <p class="text-xs font-medium text-sky-600 mt-0.5">{{ $spec->name }}</p>
                                            <div
                                                class="flex items-center justify-between text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                                                <span>Стаж {{ $years }} {{ $yearWord }}</span>
                                                <span><span class="text-amber-400">★</span> 4.9 (128 отзывов)</span>
                                            </div>
                                            <div class="mt-4">
                                                @if($isPatient)
                                                    <a href="{{ route('patient.dashboard', ['doctor_id' => $doc->id]) }}#book"
                                                        class="block w-full text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition">
                                                        Записаться
                                                    </a>
                                                @elseif(auth()->check())
                                                    <button type="button"
                                                        onclick="showToast('Записаться на приём могут только пациенты', 'error')"
                                                        class="block w-full text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition cursor-pointer">
                                                        Записаться
                                                    </button>
                                                @else
                                                    <a href="{{ route('login') }}"
                                                        class="block w-full text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700 transition">
                                                        Записаться
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="height: 368px;"
                                class="rounded-xl border border-slate-200 bg-slate-50/50 p-6 flex items-center justify-center text-center text-xs text-slate-400">
                                В данном отделении пока нет активных специалистов.
                            </div>
                        @endif
                    </div>
                </section>
            @endforeach
        </div>
    </main>

    <script src="{{ asset('js/clinic.js') }}"></script>
    <script src="{{ asset('js/carousel.js') }}"></script>
</body>

</html>