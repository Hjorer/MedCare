<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>МедКеа Клиника</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ bookingModal: false }" @keydown.escape.window="bookingModal = false"
    class="bg-slate-50 text-slate-900 font-sans antialiased">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3">
                <div
                    class="w-8 h-8 bg-sky-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                    +</div>
                <div>
                    <span class="font-bold text-lg text-slate-900 block leading-none">МедКеа</span>
                    <span class="text-[10px] tracking-widest text-slate-400 uppercase">Клиника</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-600">
                <a href="#specialties" class="hover:text-sky-600">Специалисты</a>
                <a href="#specialties" class="hover:text-sky-600">Направления</a>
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
                        <button @click="bookingModal = true" type="button"
                            class="inline-flex items-center justify-center px-6 py-3 bg-sky-600 text-white font-medium text-sm rounded-lg hover:bg-sky-700 shadow-sm w-auto h-auto">
                            Записаться на прием →
                        </button>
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
                        <span class="text-xs font-medium">Заглушка фото врача</span>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white p-4 rounded-xl shadow-md border border-slate-100">
                        <div class="flex text-amber-400 text-xs mb-1">★★★★★</div>
                        <div class="text-xs font-bold text-slate-900">4.9/5 на основе 1 200+ отзывов</div>
                    </div>
                </div>
            </div>

            <form action="#doctors" method="GET"
                class="mt-14 bg-white p-3 rounded-xl shadow-sm border border-slate-200 grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5 flex items-center px-3 border-b md:border-b-0 md:border-r border-slate-100">
                    <input type="text" name="search" placeholder="Поиск врача, специальности или услуги..."
                        class="w-full text-sm border-none focus:ring-0 text-slate-700 placeholder-slate-400">
                </div>
                <div class="md:col-span-3 flex items-center px-2 border-b md:border-b-0 md:border-r border-slate-100">
                    <select name="specialty"
                        class="w-full text-sm border-none focus:ring-0 text-slate-700 bg-transparent">
                        <option value="">Все специальности</option>
                        <option value="cardiology">Кардиология</option>
                        <option value="dentistry">Стоматология</option>
                        <option value="therapy">Терапия</option>
                        <option value="pediatrics">Педиатрия</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-center px-2">
                    <select name="availability"
                        class="w-full text-sm border-none focus:ring-0 text-slate-700 bg-transparent">
                        <option value="week">На этой неделе</option>
                        <option value="today">Сегодня</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full h-full py-2.5 px-4 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">
                        Найти врача
                    </button>
                </div>
            </form>
        </div>
    </section>
    <section id="specialties" class="py-12 max-w-7xl mx-auto px-6">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Забота на каждом этапе жизни</h2>
                <p class="text-sm text-slate-500 mt-1">Выберите нужное медицинское направление</p>
            </div>
            <a href="#doctors" class="text-sm font-medium text-sky-600 hover:text-sky-700">Все направления →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <a href="#doctors"
                class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-300 transition group">
                <div class="flex justify-between items-start mb-4">
                    <span class="font-semibold text-slate-900 group-hover:text-sky-600">Кардиология</span>
                    <span class="text-slate-400 group-hover:text-sky-600">↗</span>
                </div>
                <p class="text-xs text-slate-500">Диагностика и лечение сердечно-сосудистой системы</p>
            </a>

            <a href="#doctors"
                class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-300 transition group">
                <div class="flex justify-between items-start mb-4">
                    <span class="font-semibold text-slate-900 group-hover:text-sky-600">Стоматология</span>
                    <span class="text-slate-400 group-hover:text-sky-600">↗</span>
                </div>
                <p class="text-xs text-slate-500">Здоровая и красивая улыбка без боли</p>
            </a>

            <a href="#doctors"
                class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-300 transition group">
                <div class="flex justify-between items-start mb-4">
                    <span class="font-semibold text-slate-900 group-hover:text-sky-600">Терапия</span>
                    <span class="text-slate-400 group-hover:text-sky-600">↗</span>
                </div>
                <p class="text-xs text-slate-500">Первичный осмотр и комплексная забота</p>
            </a>

            <a href="#doctors"
                class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-300 transition group">
                <div class="flex justify-between items-start mb-4">
                    <span class="font-semibold text-slate-900 group-hover:text-sky-600">Педиатрия</span>
                    <span class="text-slate-400 group-hover:text-sky-600">↗</span>
                </div>
                <p class="text-xs text-slate-500">Бережное лечение самых маленьких пациентов</p>
            </a>
        </div>
    </section>

    <section id="doctors" class="py-12 max-w-7xl mx-auto px-6">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Специалисты, которым доверяют</h2>
                <p class="text-sm text-slate-500 mt-1">Познакомьтесь с ведущими врачами нашей клиники</p>
            </div>
            <a href="{{ route('login') }}" class="text-sm font-medium text-sky-600 hover:text-sky-700">Все врачи →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div
                    class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100">
                    <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-xs">Заглушка фото</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-slate-900 text-base">Врач Специалист №1</h3>
                    <p class="text-xs font-medium text-sky-600 mt-0.5">Кардиолог</p>
                    <div
                        class="flex items-center justify-between text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                        <span>Стаж 12 лет</span>
                        <span><span class="text-amber-400">★</span> 4.9 (128 отзывов)</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <a href="{{ route('login') }}"
                            class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700">Записаться</a>
                        <a href="{{ route('login') }}"
                            class="text-xs font-medium text-sky-600 hover:underline">Подробнее →</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div
                    class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100">
                    <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-xs">Заглушка фото</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-slate-900 text-base">Врач Специалист №2</h3>
                    <p class="text-xs font-medium text-sky-600 mt-0.5">Врач-терапевт</p>
                    <div
                        class="flex items-center justify-between text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                        <span>Стаж 15 лет</span>
                        <span><span class="text-amber-400">★</span> 4.9 (142 отзыва)</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <a href="{{ route('login') }}"
                            class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700">Записаться</a>
                        <a href="{{ route('login') }}"
                            class="text-xs font-medium text-sky-600 hover:underline">Подробнее →</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div
                    class="h-52 bg-slate-100 flex flex-col items-center justify-center text-slate-400 border-b border-slate-100">
                    <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-xs">Заглушка фото</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-slate-900 text-base">Врач Специалист №3</h3>
                    <p class="text-xs font-medium text-sky-600 mt-0.5">Педиатр</p>
                    <div
                        class="flex items-center justify-between text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                        <span>Стаж 9 лет</span>
                        <span><span class="text-amber-400">★</span> 4.8 (115 отзывов)</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <a href="{{ route('login') }}"
                            class="flex-1 text-center py-2 px-3 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700">Записаться</a>
                        <a href="{{ route('login') }}"
                            class="text-xs font-medium text-sky-600 hover:underline">Подробнее →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="contacts" class="py-12 max-w-7xl mx-auto px-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="text-2xl font-bold text-slate-900">Качественная медицина ближе, чем кажется.</h2>
                <p class="text-sm text-slate-500">Современное оборудование, внимательный персонал и комфортная
                    атмосфера.</p>
                <a href="#contacts"
                    class="inline-block px-4 py-2 bg-sky-600 text-white text-xs font-medium rounded-lg hover:bg-sky-700">Построить
                    маршрут ↗</a>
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
                <span class="font-bold text-slate-900">+ МедКеа Клиника</span>
                <span>• Забота о вашем здоровье</span>
            </div>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-slate-900">Политика конфиденциальности</a>
                <a href="#" class="hover:text-slate-900">Пользовательское соглашение</a>
                <span>© 2026 МедКеа Клиника</span>
            </div>
        </div>
    </footer>
    <div x-show="bookingModal" style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <div x-show="bookingModal" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="bookingModal = false"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

        <div x-show="bookingModal" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6 z-10">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Быстрая запись на прием</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Без регистрации — оператор перезвонит для подтверждения</p>
                </div>
                <button @click="bookingModal = false" type="button"
                    class="text-slate-400 hover:text-slate-700 text-lg font-bold">✕</button>
            </div>

            <form action="{{ route('guest.booking') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ваше ФИО</label>
                        <input type="text" name="guest_name" required placeholder="Иванов Иван"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Номер телефона</label>
                        <input type="tel" name="guest_phone" required placeholder="+7 (999) 000-00-00"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Выберите врача</label>
                    <select name="doctor_id" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->user->name }} — {{ $doctor->specialty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Услуга</label>
                    <select name="service_id"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}
                                ({{ number_format($service->price, 0, ',', ' ') }} ₽)</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Дата</label>
                        <input type="date" name="appointment_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            min="{{ date('Y-m-d') }}" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Желаемое время</label>
                        <select name="appointment_time" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="09:00:00">09:00</option>
                            <option value="10:30:00">10:30</option>
                            <option value="12:00:00">12:00</option>
                            <option value="14:30:00">14:30</option>
                            <option value="16:00:00">16:00</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button @click="bookingModal = false" type="button"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        Отправить заявку
                    </button>
                </div>
            </form>
        </div>
    </div>
        <div x-data="{
            open: false,
            name: '',
            text: '',
            messages: [],
            async loadMessages() {
                try {
                    const res = await fetch('{{ route('chat.fetch') }}', {
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        this.messages = await res.json();
                    }
                } catch (e) {}
            },
            async sendMessage() {
                if (!this.text.trim()) return;
                const body = this.text;
                this.text = '';
                try {
                    const res = await fetch('{{ route('chat.send') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ sender_name: this.name, message: body })
                    });
                    if (res.ok) {
                        const saved = await res.json();
                        this.messages.push(saved);
                    }
                } catch (e) {}
            }
         }"
         x-init="loadMessages(); setInterval(() => { if(open) loadMessages() }, 3000)"
         class="fixed bottom-6 right-6 z-50">

        <div x-show="open"
             x-transition
             style="display: none;"
             class="mb-4 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">

            <div class="bg-sky-600 text-white px-5 py-4 flex items-center justify-between">
                <div>
                    <p class="font-bold text-sm">Онлайн-регистратура</p>
                    <p class="text-[11px] text-sky-100">Оператор на связи • Ответим за минуту</p>
                </div>
                <button @click="open = false" type="button" class="text-sky-100 hover:text-white font-bold">✕</button>
            </div>

            <div class="p-4 h-72 overflow-y-auto space-y-3 bg-slate-50 text-xs">
                <div class="bg-white p-3 rounded-xl border border-slate-200 text-slate-700 max-w-[85%]">
                    Здравствуйте! Напишите, к какому врачу вы хотите записаться или задайте вопрос.
                </div>

                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender_type === 'guest' ? 'flex justify-end' : 'flex justify-start'">
                        <div :class="msg.sender_type === 'guest' ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800'"
                             class="px-3.5 py-2.5 rounded-xl max-w-[85%] shadow-xs">
                            <p class="text-[10px] opacity-75 mb-0.5" x-text="msg.sender_name"></p>
                            <p x-text="msg.message"></p>
                        </div>
                    </div>
                </template>
            </div>

            <form @submit.prevent="sendMessage" class="p-3 bg-white border-t border-slate-100 space-y-2">
                <input x-model="name" type="text" placeholder="Ваше имя (необязательно)" class="w-full text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500 py-1.5">
                <div class="flex gap-2">
                    <input x-model="text" type="text" placeholder="Введите сообщение..." class="flex-1 text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                    <button type="submit" class="px-3.5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        ➤
                    </button>
                </div>
            </form>
        </div>

        <button @click="open = !open; if(open) loadMessages()" type="button" class="ml-auto flex items-center gap-2 px-5 py-3.5 bg-sky-600 hover:bg-sky-700 text-white rounded-full shadow-lg font-semibold text-sm transition">
            <span>💬 Чат с оператором</span>
        </button>
    </div>

</body>

</html>