@extends('layouts.app')

@section('title', 'Обзор клиники')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 28px;">
        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Обзор клиники</h2>
                <p class="text-sm text-slate-500 mt-1">Ключевые показатели, врачи, услуги и управление ролями.</p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;" class="shrink-0">
                <select id="admin-month-select" onchange="changeAdminMonth(this.value)"
                    style="padding-right: 36px; min-width: 165px;"
                    class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:ring-sky-500 focus:border-sky-500 cursor-pointer">
                    @foreach($availableMonths as $m)
                        <option value="{{ $m['value'] }}" {{ $selectedMonth === $m['value'] ? 'selected' : '' }}>
                            {{ $m['label'] }}
                        </option>
                    @endforeach
                </select>
                <a id="admin-export-link" href="{{ route('admin.export', ['month' => $selectedMonth]) }}" download
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 whitespace-nowrap transition shrink-0">
                    <span>Экспорт Excel</span>
                    <span>↓</span>
                </a>
            </div>
        </div>

        <div id="admin-kpi-grid" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs font-medium text-slate-500">Всего пациентов</p>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($totalPatients, 0, ',', ' ') }}</p>
                <p class="text-[11px] font-semibold mt-2 {{ $patientsGrowth >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $patientsGrowth >= 0 ? '↑' : '↓' }} {{ abs($patientsGrowth) }}% к прошлому месяцу
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-slate-500">Визитов за месяц ({{ $monthVisits }}) / сегодня</p>
                    <img src="{{ asset('icons/calendar icon.svg') }}" alt="" class="w-4 h-4 opacity-60">
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ $todayVisits }}</p>
                <p class="text-[11px] font-semibold mt-2 {{ $visitsGrowth >= 0 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $visitsGrowth >= 0 ? '↑' : '↓' }} {{ abs($visitsGrowth) }}% к среднему за день
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-slate-500">Выручка за месяц</p>
                    <span class="text-xs font-bold text-sky-600">₽</span>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($monthlyRevenue, 0, ',', ' ') }} ₽</p>
                <p class="text-[11px] font-semibold mt-2 {{ $revenueGrowth >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $revenueGrowth >= 0 ? '↑' : '↓' }} {{ abs($revenueGrowth) }}% к прошлому месяцу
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
                    <div style="min-width: 190px;">
                        <select id="admin-doc-spec" onchange="filterAdminDoctors()">
                            <option value="all">Все специальности</option>
                            @foreach($specialties as $specialty)
                                <option value="{{ $specialty->name }}">{{ $specialty->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" onclick="ClinicCore.UI.openModal('add-doctor-modal')"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 whitespace-nowrap shrink-0 cursor-pointer">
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
                                        <div style="width: 36px; height: 36px;"
                                            class="doc-avatar-cell shrink-0 rounded-full bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                            @if($doc->user->avatar_url)
                                                <img src="{{ $doc->user->avatar_url }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-4 h-4 opacity-60">
                                            @endif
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
                                    <button type="button" data-id="{{ $doc->id }}" data-name="{{ $doc->user->name }}"
                                        data-specialty-id="{{ $doc->specialty_id }}" data-schedule="{{ $doc->schedule }}"
                                        data-gender="{{ $doc->user->gender ?? '' }}"
                                        data-birth-date="{{ $doc->user->birth_date ? \Carbon\Carbon::parse($doc->user->birth_date)->format('Y-m-d') : '' }}"
                                        data-avatar-url="{{ $doc->user->avatar_url ?? '' }}"
                                        onclick="openEditDoctorFromBtn(this)"
                                        class="font-medium text-sky-600 hover:underline cursor-pointer">
                                        Изменить
                                    </button>
                                    <button type="button"
                                        onclick="ajaxDeleteRow(this, '{{ route('admin.doctors.destroy', $doc) }}', '{{ csrf_token() }}')"
                                        class="font-medium text-red-500 hover:underline cursor-pointer">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span id="admin-doctors-counter" data-total="{{ $doctors->total() }}">
                    Показано {{ $doctors->firstItem() ?? 0 }}–{{ $doctors->lastItem() ?? 0 }} из {{ $doctors->total() }}
                    врачей
                </span>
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
                                    <td class="py-4 px-6 text-right">
                                        <div
                                            style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 10px;">
                                            <button type="button"
                                                onclick="openEditService({{ $srv->id }}, '{{ addslashes($srv->name) }}', {{ $srv->price }})"
                                                class="font-medium text-sky-600 hover:underline cursor-pointer">
                                                Изменить
                                            </button>
                                            <button type="button"
                                                onclick="ajaxDeleteRow(this, '{{ route('admin.services.destroy', $srv) }}', '{{ csrf_token() }}')"
                                                title="Удалить услугу" class="del-chat-btn">
                                                <svg class="icon-cross w-4 h-4" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                <svg class="icon-trash w-4 h-4" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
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

            <section id="users" class="lg:col-span-6 bg-white rounded-xl border border-slate-200">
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
                                        <select name="role" style="padding-right: 32px;"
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
                                        <button type="button" data-id="{{ $usr->id }}" data-name="{{ $usr->name }}"
                                            data-email="{{ $usr->email }}" data-role="{{ $usr->role }}"
                                            data-gender="{{ $usr->gender ?? '' }}"
                                            data-birth-date="{{ $usr->birth_date?->format('Y-m-d') ?? '' }}"
                                            data-avatar-url="{{ $usr->avatar_url ?? '' }}" onclick="openEditUserFromBtn(this)"
                                            class="font-medium text-sky-600 hover:underline whitespace-nowrap cursor-pointer">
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
                </div>
            </section>
        </div>
        <div class="bg-sky-50/60 border border-sky-100 rounded-xl p-5 flex items-center justify-between gap-4">
            <div>
                <h4 class="text-xs font-bold text-slate-900">Контроль доступа и безопасность</h4>
                <p class="text-xs text-slate-500 mt-0.5">Все изменения ролей и медицинских записей защищены проверкой прав
                    на сервере.</p>
            </div>
            <a href="{{ route('admin.audit') }}" class="text-xs font-semibold text-sky-600 hover:underline shrink-0">
                Журнал прав →
            </a>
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
    <div id="edit-doctor-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div style="width: 100%; max-width: 480px;" class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Редактировать данные врача</h3>
                <button type="button" onclick="ClinicCore.UI.closeModal('edit-doctor-modal')"
                    class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
            </div>

            <form id="edit-doctor-form" onsubmit="submitEditDoctor(event, '{{ csrf_token() }}')"
                enctype="multipart/form-data" class="mt-4 space-y-4 text-xs">
                <input type="hidden" id="edit-doc-id">
                <input type="hidden" name="remove_avatar" id="edit-doc-remove-avatar" value="0">

                <div
                    class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div id="edit-doc-avatar-preview" style="width: 48px; height: 48px;"
                            class="rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-5 h-5 opacity-50">
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Фото специалиста</p>
                            <p class="text-[11px] text-slate-400">JPG, PNG, WEBP до 3 МБ</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <label
                            class="px-3 py-1.5 bg-white border border-slate-200 hover:border-sky-300 text-slate-700 font-semibold rounded-lg cursor-pointer">
                            <span>Загрузить</span>
                            <input type="file" name="avatar" id="edit-doc-avatar-input"
                                accept="image/jpeg,image/png,image/webp" class="hidden"
                                onchange="previewAdminAvatar(this, 'edit-doc-avatar-preview', 'edit-doc-remove-avatar', 'edit-doc-del-avatar-btn')">
                        </label>
                        <button type="button" id="edit-doc-del-avatar-btn"
                            onclick="clearAdminAvatar('edit-doc-avatar-input', 'edit-doc-avatar-preview', 'edit-doc-remove-avatar', this)"
                            class="hidden px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-lg cursor-pointer">
                            Удалить
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-600 mb-1">ФИО врача</label>
                    <input type="text" id="edit-doc-name" name="name" required
                        class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Специальность</label>
                        <select id="edit-doc-spec" name="specialty_id" required>
                            @foreach($specialties as $spec)
                                <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">График работы</label>
                        <input type="text" id="edit-doc-schedule" name="schedule"
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Пол</label>
                        <select id="edit-doc-gender" name="gender">
                            <option value="">Не указан</option>
                            <option value="male">Мужской</option>
                            <option value="female">Женский</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Дата рождения</label>
                        <input type="date" id="edit-doc-birth" name="birth_date">
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" onclick="ClinicCore.UI.closeModal('edit-doctor-modal')"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 cursor-pointer">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-sky-600 rounded-lg hover:bg-sky-700 cursor-pointer">
                        Сохранить
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="add-doctor-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div style="width: 100%; max-width: 480px;" class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Добавить специалиста</h3>
                <button type="button" onclick="ClinicCore.UI.closeModal('add-doctor-modal')"
                    class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
            </div>

            <form action="{{ route('admin.doctors.store') }}" method="POST"
                onsubmit="submitAddDoctor(event, '{{ csrf_token() }}')" enctype="multipart/form-data"
                class="mt-4 space-y-4 text-xs">
                @csrf

                <div
                    class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div id="add-doc-avatar-preview" style="width: 48px; height: 48px;"
                            class="rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-5 h-5 opacity-50">
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Фото специалиста</p>
                            <p class="text-[11px] text-slate-400">Необязательно</p>
                        </div>
                    </div>
                    <label
                        class="px-3 py-1.5 bg-white border border-slate-200 hover:border-sky-300 text-slate-700 font-semibold rounded-lg cursor-pointer">
                        <span>Загрузить</span>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden"
                            onchange="previewAdminAvatar(this, 'add-doc-avatar-preview')">
                    </label>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">ФИО врача</label>
                        <input type="text" name="name" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Email для входа</label>
                        <input type="email" name="email" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Пароль</label>
                        <input type="password" name="password" required minlength="6" autocomplete="new-password"
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Специальность</label>
                        <select name="specialty_id" required>
                            @foreach($specialties as $spec)
                                <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Пол</label>
                        <select name="gender">
                            <option value="">Не указан</option>
                            <option value="male">Мужской</option>
                            <option value="female">Женский</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Дата рождения</label>
                        <input type="date" name="birth_date">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-600 mb-1">График работы</label>
                    <input type="text" name="schedule" placeholder="Пн-Пт, 09:00 - 17:00"
                        class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                </div>

                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" onclick="ClinicCore.UI.closeModal('add-doctor-modal')"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 cursor-pointer">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-sky-600 rounded-lg hover:bg-sky-700 cursor-pointer">
                        Добавить
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="edit-user-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div style="width: 100%; max-width: 480px;" class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Настройка пользователя</h3>
                <button type="button" onclick="ClinicCore.UI.closeModal('edit-user-modal')"
                    class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
            </div>

            <form id="edit-user-form" onsubmit="submitEditUser(event, '{{ csrf_token() }}')" enctype="multipart/form-data"
                class="mt-4 space-y-4 text-xs">
                <input type="hidden" id="edit-usr-id">
                <input type="hidden" name="remove_avatar" id="edit-usr-remove-avatar" value="0">

                <div
                    class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div id="edit-usr-avatar-preview" style="width: 48px; height: 48px;"
                            class="rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-5 h-5 opacity-50">
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Фотография профиля</p>
                            <p class="text-[11px] text-slate-400">JPG, PNG, WEBP до 3 МБ</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <label
                            class="px-3 py-1.5 bg-white border border-slate-200 hover:border-sky-300 text-slate-700 font-semibold rounded-lg cursor-pointer">
                            <span>Загрузить</span>
                            <input type="file" name="avatar" id="edit-usr-avatar-input"
                                accept="image/jpeg,image/png,image/webp" class="hidden"
                                onchange="previewAdminAvatar(this, 'edit-usr-avatar-preview', 'edit-usr-remove-avatar', 'edit-usr-del-avatar-btn')">
                        </label>
                        <button type="button" id="edit-usr-del-avatar-btn"
                            onclick="clearAdminAvatar('edit-usr-avatar-input', 'edit-usr-avatar-preview', 'edit-usr-remove-avatar', this)"
                            class="hidden px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-lg cursor-pointer">
                            Удалить
                        </button>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">ФИО</label>
                        <input type="text" id="edit-usr-name" name="name" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Email</label>
                        <input type="email" id="edit-usr-email" name="email" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Роль</label>
                        <select id="edit-usr-role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="doctor">Doctor</option>
                            <option value="operator">Operator</option>
                            <option value="patient">Patient</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Пол</label>
                        <select id="edit-usr-gender" name="gender">
                            <option value="">Не указан</option>
                            <option value="male">Мужской</option>
                            <option value="female">Женский</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-600 mb-1">Дата рождения</label>
                    <input type="date" id="edit-usr-birth" name="birth_date">
                </div>

                <div class="pt-3 flex items-center justify-between">
                    <button type="button" onclick="deleteUserFromModal('{{ csrf_token() }}')"
                        class="px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg cursor-pointer">
                        Удалить аккаунт
                    </button>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="ClinicCore.UI.closeModal('edit-user-modal')"
                            class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 cursor-pointer">
                            Отмена
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-sky-600 rounded-lg hover:bg-sky-700 cursor-pointer">
                            Сохранить
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/admin-dashboard.js') }}" data-page-script="1"></script>
@endpush