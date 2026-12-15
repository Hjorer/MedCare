@extends('layouts.app')

@section('title', 'Обзор клиники')

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Обзор клиники</h2>
                <p class="text-sm text-slate-500 mt-1">Полная картина работы клиники в одном месте.</p>
            </div>
            <div class="flex items-center gap-3">
                <select
                    class="text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                    <option>Декабрь 2026</option>
                    <option>Ноябрь 2026</option>
                </select>
                <button type="button" onclick="window.print()"
                    class="px-4 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50">
                    Экспорт ↓
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Всего пациентов</span>
                    <img src="{{ asset('icons/arrow-up-right.svg') }}" alt="" class="w-4 h-4">
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalPatients, 0, ',', ' ') }}</p>
                <p class="text-xs text-slate-400 mt-2">
                    <span class="text-emerald-600 font-semibold">↑ 12.8%</span> к прошлому месяцу
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Визитов сегодня</span>
                    <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4">
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $todayVisits }}</p>
                <p class="text-xs text-slate-400 mt-2">
                    <span class="text-emerald-600 font-semibold">↑ 8.2%</span> к среднему за день
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Выручка за месяц</span>
                    <span class="text-sky-600 font-bold text-base">₽</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($monthlyRevenue, 0, ',', ' ') }} ₽</p>
                <p class="text-xs text-slate-400 mt-2">
                    <span class="text-emerald-600 font-semibold">↑ 16.4%</span> к прошлому месяцу
                </p>
            </div>
        </div>

        <section id="doctors" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Врачи</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Управление специалистами, графиком и профилями.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <input id="admin-doc-search" oninput="filterAdminDoctors()" type="text" placeholder="Поиск врача..."
                        class="text-xs rounded-lg border-slate-200 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                    <select id="admin-doc-spec" onchange="filterAdminDoctors()"
                        class="text-xs font-medium text-slate-700 bg-white border-slate-200 rounded-lg px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="all">Все специальности</option>
                        @foreach($specialties as $specialty)
                            <option value="{{ $specialty->name }}">{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                    <button type="button"
                        onclick="document.getElementById('add-doctor-modal').classList.remove('hidden'); document.getElementById('add-doctor-modal').classList.add('flex');"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        + Добавить врача
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-6">Врач</th>
                            <th class="py-3 px-6">Специальность</th>
                            <th class="py-3 px-6">График работы</th>
                            <th class="py-3 px-6">Статус</th>
                            <th class="py-3 px-6 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody id="doctors-tbody" class="divide-y divide-slate-100 text-xs">
                        @foreach($doctors as $doc)
                            <tr id="doc-row-{{ $doc->id }}" data-user-id="{{ $doc->user_id }}" class="admin-doc-row"
                                data-name="{{ mb_strtolower($doc->user->name) }}" data-spec="{{ $doc->specialty->name }}">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 shrink-0 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center">
                                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-60">
                                        </div>
                                        <div>
                                            <p class="doc-name-cell font-bold text-slate-900">{{ $doc->user->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $doc->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="doc-spec-cell py-4 px-6 text-slate-700">{{ $doc->specialty->name }}</td>
                                <td class="doc-sched-cell py-4 px-6 text-slate-500">{{ $doc->schedule }}</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Доступен</span>
                                </td>
                                <td class="py-4 px-6 text-right space-x-3">
                                    <button type="button"
                                        onclick="openEditDoctor({{ $doc->id }}, '{{ addslashes($doc->user->name) }}', {{ $doc->specialty_id }}, '{{ addslashes($doc->schedule) }}')"
                                        class="font-medium text-sky-600 hover:underline">Изменить</button>
                                    <button type="button"
                                        onclick="ajaxDeleteRow(this, '{{ route('admin.doctors.destroy', $doc) }}', '{{ csrf_token() }}')"
                                        class="font-medium text-red-500 hover:underline">Удалить</button>
                                </td>
                            </tr>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span>Показано {{ $doctors->firstItem() ?? 0 }}–{{ $doctors->lastItem() ?? 0 }} из {{ $doctors->total() }}
                    врачей</span>
                <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>Всего пользователей в системе: {{ $users->count() }}</span>
                </div>
            </div>
        </section>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section id="services" class="lg:col-span-6 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Услуги и цены</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Актуальный прайс-лист клиники.</p>
                    </div>
                    <button type="button"
                        onclick="document.getElementById('add-service-modal').classList.remove('hidden'); document.getElementById('add-service-modal').classList.add('flex');"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 shrink-0">
                        + Добавить услугу
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                                <th class="py-3 px-6">Услуга</th>
                                <th class="py-3 px-6">Цена</th>
                                <th class="py-3 px-6 text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody id="services-tbody" class="divide-y divide-slate-100 text-xs">
                            @foreach($services as $srv)
                                <tr>
                                    <td class="srv-name-cell py-4 px-6 font-medium text-slate-900">{{ $srv->name }}</td>
                                    <td class="srv-price-cell py-4 px-6 font-bold text-slate-900">
                                        {{ number_format($srv->price, 0, ',', ' ') }} ₽
                                    </td>
                                    <td class="py-4 px-6 text-right space-x-3">
                                        <button type="button"
                                            onclick="openEditService({{ $srv->id }}, '{{ addslashes($srv->name) }}', {{ (int) $srv->price }})"
                                            class="font-medium text-sky-600 hover:underline">Изменить</button>
                                        <button type="button"
                                            onclick="ajaxDeleteRow(this, '{{ route('admin.services.destroy', $srv) }}', '{{ csrf_token() }}')"
                                            class="text-red-500 hover:underline font-bold">✕</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>Показано {{ $services->firstItem() ?? 0 }}–{{ $services->lastItem() ?? 0 }} из
                        {{ $services->total() }} услуг</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ $services->previousPageUrl() ?? '#' }}" class="px-2 py-1 hover:text-slate-700">‹</a>
                        <span class="font-bold text-slate-900">{{ $services->currentPage() }}</span>
                        <a href="{{ $services->nextPageUrl() ?? '#' }}" class="px-2 py-1 hover:text-slate-700">›</a>
                    </div>
                </div>
            </section>

            <section id="users" class="lg:col-span-6 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Роли пользователей</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Управление доступом к рабочему пространству клиники.</p>
                    </div>
                    <button type="button"
                        onclick="document.getElementById('add-doctor-modal').classList.remove('hidden'); document.getElementById('add-doctor-modal').classList.add('flex');"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 shrink-0">
                        + Пригласить
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                                <th class="py-3 px-6">Пользователь</th>
                                <th class="py-3 px-6">Роль</th>
                                <th class="py-3 px-6 text-right">Действие</th>
                            </tr>
                        </thead>
                        <tbody id="users-tbody" class="divide-y divide-slate-100 text-xs">
                            @foreach($users as $usr)
                                <tr id="user-row-{{ $usr->id }}">
                                    <td class="py-3.5 px-6">
                                        <p class="usr-name-cell font-bold text-slate-900">{{ $usr->name }}</p>
                                        <p class="usr-email-cell text-[11px] text-slate-400">{{ $usr->email }}</p>
                                    </td>
                                    <td class="py-3.5 px-6">
                                        <select name="'role'" style="padding-right: 32px;"
                                            onchange="ajaxChangeRole(this, '{{ route('admin.users.role', $usr) }}', '{{ csrf_token() }}')"
                                            class="text-xs font-medium rounded-lg border border-slate-200 bg-white py-1.5 px-3 text-slate-700 focus:ring-sky-500 focus:border-sky-500 min-w-[125px]">
                                            <option value="admin" {{ $usr->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="doctor" {{ $usr->role === 'doctor' ? 'selected' : '' }}>Doctor</option>
                                            <option value="operator" {{ $usr->role === 'operator' ? 'selected' : '' }}>Operator
                                            </option>
                                            <option value="patient" {{ $usr->role === 'patient' ? 'selected' : '' }}>Patient
                                            </option>
                                        </select>
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        <button type="button"
                                            onclick="openEditUser({{ $usr->id }}, '{{ addslashes($usr->name) }}', '{{ addslashes($usr->email) }}', '{{ $usr->role }}')"
                                            class="font-medium text-sky-600 hover:underline">
                                            Настроить
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>Всего пользователей в системе: {{ $users->count() }}</span>
                    <div
                        class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                        <span>Всего пользователей в системе: {{ $users->count() }}</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="bg-sky-50/70 border border-sky-100 rounded-xl p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-900">Контроль доступа и безопасность</p>
                <p class="text-xs text-slate-500 mt-0.5">Все изменения ролей и медицинских записей защищены проверкой прав
                    на сервере.</p>
            </div>
            <a href="#users" class="text-xs font-semibold text-sky-600 hover:underline shrink-0">Журнал прав →</a>
        </div>
        <div id="add-doctor-modal" style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
            class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Добавить специалиста</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Создание профиля врача и учетной записи</p>
                    </div>
                    <button type="button"
                        onclick="document.getElementById('add-doctor-modal').classList.add('hidden'); document.getElementById('add-doctor-modal').classList.remove('flex');"
                        class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
                </div>
                <form action="{{ route('admin.doctors.store') }}" method="POST"
                    onsubmit="submitAddDoctor(event, '{{ csrf_token() }}')" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">ФИО врача</label>
                        <input type="text" name="name" required placeholder="Смирнова Анна Сергеевна"
                            class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email для входа</label>
                        <input type="email" name="email" required placeholder="doctor@medcare.ru"
                            class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Специальность</label>
                            <select name="specialty_id" required
                                class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                                @foreach($specialties as $specialty)
                                    <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Стаж (лет)</label>
                            <input type="number" name="experience_years" value="5" min="0" required
                                class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Кабинет</label>
                            <input type="text" name="room" placeholder="Кабинет 204"
                                class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">График</label>
                            <input type="text" name="schedule" value="Пн–Пт, 09:00–17:00"
                                class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button"
                            onclick="document.getElementById('add-doctor-modal').classList.add('hidden'); document.getElementById('add-doctor-modal').classList.remove('flex');"
                            class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                            Отмена
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                            Сохранить врача
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="add-service-modal" style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
            class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Добавить услугу в прайс</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Новая медицинская услуга клиники</p>
                    </div>
                    <button type="button"
                        onclick="document.getElementById('add-service-modal').classList.add('hidden'); document.getElementById('add-service-modal').classList.remove('flex');"
                        class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
                </div>
                <form action="{{ route('admin.services.store') }}" method="POST"
                    onsubmit="submitAddService(event, '{{ csrf_token() }}')" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Отделение / Специальность</label>
                        <select name="specialty_id" required
                            class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                            @foreach($specialties as $specialty)
                                <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Название услуги</label>
                        <input type="text" name="name" required placeholder="Консультация кардиолога"
                            class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Стоимость (₽)</label>
                        <input type="number" name="price" required min="0" placeholder="2500"
                            class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button"
                            onclick="document.getElementById('add-service-modal').classList.add('hidden'); document.getElementById('add-service-modal').classList.remove('flex');"
                            class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                            Отмена
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                            Добавить услугу
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="edit-doctor-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Редактировать врача</h3>
                <button type="button"
                    onclick="document.getElementById('edit-doctor-modal').classList.add('hidden'); document.getElementById('edit-doctor-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form onsubmit="submitEditDoctor(event, '{{ csrf_token() }}')" class="mt-4 space-y-4">
                <input type="hidden" id="edit-doc-id">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ФИО врача</label>
                    <input type="text" id="edit-doc-name" required
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Специальность</label>
                    <select id="edit-doc-spec"
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        @foreach($specialties as $specialty)
                            <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">График работы</label>
                    <input type="text" id="edit-doc-schedule" required
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button"
                        onclick="document.getElementById('edit-doctor-modal').classList.add('hidden'); document.getElementById('edit-doctor-modal').classList.remove('flex');"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg">Отмена</button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
    <div id="edit-service-modal" style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
        class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Редактировать услугу</h3>
                <button type="button"
                    onclick="document.getElementById('edit-service-modal').classList.add('hidden'); document.getElementById('edit-service-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form onsubmit="submitEditService(event, '{{ csrf_token() }}')" class="mt-4 space-y-4">
                <input type="hidden" id="edit-srv-id">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Название услуги</label>
                    <input type="text" id="edit-srv-name" required
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Цена (₽)</label>
                    <input type="number" id="edit-srv-price" required min="0"
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button"
                        onclick="document.getElementById('edit-service-modal').classList.add('hidden'); document.getElementById('edit-service-modal').classList.remove('flex');"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg">Отмена</button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
    <div id="edit-user-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Настройка пользователя</h3>
                <button type="button"
                    onclick="document.getElementById('edit-user-modal').classList.add('hidden'); document.getElementById('edit-user-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form onsubmit="submitEditUser(event, '{{ csrf_token() }}')" class="mt-4 space-y-4">
                <input type="hidden" id="edit-usr-id">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ФИО пользователя</label>
                    <input type="text" id="edit-usr-name" required
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Электронная почта</label>
                    <input type="email" id="edit-usr-email" required
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Системная роль</label>
                    <select id="edit-usr-role"
                        class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        <option value="admin">Admin</option>
                        <option value="doctor">Doctor</option>
                        <option value="operator">Operator</option>
                        <option value="patient">Patient</option>
                    </select>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" onclick="deleteUserFromModal('{{ csrf_token() }}')"
                        class="px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                        Удалить
                    </button>

                    <div class="flex items-center gap-3">
                        <button type="button"
                            onclick="document.getElementById('edit-user-modal').classList.add('hidden'); document.getElementById('edit-user-modal').classList.remove('flex');"
                            class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                            Отмена
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                            Сохранить
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection