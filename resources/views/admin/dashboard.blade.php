@extends('layouts.app')

@section('title', 'Обзор клиники')

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div>
            <h2 class="text-2xl font-bold text-slate-900">Обзор клиники</h2>
            <p class="text-sm text-slate-500 mt-1">Сводная статистика и управление ресурсами медицинского центра.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <span class="text-xs font-medium text-slate-500">Всего пациентов</span>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalPatients }}</p>
                <p class="text-xs text-emerald-600 font-semibold mt-2">Активная база клиники</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <span class="text-xs font-medium text-slate-500">Визитов сегодня</span>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $todayVisits }}</p>
                <p class="text-xs text-sky-600 font-semibold mt-2">По текущему расписанию</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <span class="text-xs font-medium text-slate-500">Выручка за завершенные приемы</span>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($monthlyRevenue, 0, ',', ' ') }} ₽</p>
                <p class="text-xs text-emerald-600 font-semibold mt-2">Суммарно по услугам</p>
            </div>
        </div>

        <section id="doctors" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 mb-4">Врачи клиники</h3>
                <form action="{{ route('admin.doctors.store') }}" method="POST"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="ФИО врача" required
                        class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                    <input type="email" name="email" placeholder="Email для входа" required
                        class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                    <select name="specialty_id" required
                        class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                        @foreach($specialties as $specialty)
                            <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="room" placeholder="Кабинет (напр. Каб. 105)"
                        class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                    <button type="submit"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        + Добавить врача
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-6">Врач</th>
                            <th class="py-3 px-6">Специальность</th>
                            <th class="py-3 px-6">Кабинет / График</th>
                            <th class="py-3 px-6 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($doctors as $doc)
                            <tr>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">{{ $doc->user->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $doc->user->email }}</p>
                                </td>
                                <td class="py-4 px-6 text-slate-700">{{ $doc->specialty->name }}</td>
                                <td class="py-4 px-6 text-slate-500">{{ $doc->room }} • {{ $doc->schedule }}</td>
                                <td class="py-4 px-6 text-right">
                                    <form action="{{ route('admin.doctors.destroy', $doc) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-500 hover:underline">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-slate-100">
                {{ $doctors->links() }}
            </div>
        </section>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section id="services" class="lg:col-span-6 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 mb-3">Услуги и цены</h3>
                    <form action="{{ route('admin.services.store') }}" method="POST"
                        class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                        @csrf
                        <select name="specialty_id" required
                            class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                            @foreach($specialties as $specialty)
                                <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="name" placeholder="Название услуги" required
                            class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                        <input type="number" name="price" placeholder="Цена (₽)" required min="0"
                            class="text-xs rounded-lg border-slate-200 focus:ring-sky-500 focus:border-sky-500">
                        <button type="submit"
                            class="px-3 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                            + Добавить
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                                <th class="py-3 px-6">Услуга</th>
                                <th class="py-3 px-6">Цена</th>
                                <th class="py-3 px-6 text-right">Удалить</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($services as $srv)
                                <tr>
                                    <td class="py-3.5 px-6">
                                        <p class="font-medium text-slate-900">{{ $srv->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $srv->specialty->name }}</p>
                                    </td>
                                    <td class="py-3.5 px-6 font-bold text-slate-900">
                                        {{ number_format($srv->price, 0, ',', ' ') }} ₽</td>
                                    <td class="py-3.5 px-6 text-right">
                                        <form action="{{ route('admin.services.destroy', $srv) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline">✕</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 border-t border-slate-100">
                    {{ $services->links() }}
                </div>
            </section>
            <section id="users" class="lg:col-span-6 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Роли пользователей</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Смена роли применяется сразу после выбора из списка.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                                <th class="py-3 px-6">Пользователь</th>
                                <th class="py-3 px-6 text-right">Роль в системе</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($users as $usr)
                                <tr>
                                    <td class="py-3.5 px-6">
                                        <p class="font-bold text-slate-900">{{ $usr->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $usr->email }}</p>
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        <form action="{{ route('admin.users.role', $usr) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" onchange="this.form.submit()"
                                                class="text-[11px] font-semibold rounded-lg border-slate-200 py-1 px-2 text-slate-700 focus:ring-sky-500">
                                                <option value="admin" {{ $usr->role === 'admin' ? 'selected' : '' }}>Admin
                                                </option>
                                                <option value="doctor" {{ $usr->role === 'doctor' ? 'selected' : '' }}>Doctor
                                                </option>
                                                <option value="operator" {{ $usr->role === 'operator' ? 'selected' : '' }}>
                                                    Operator</option>
                                                <option value="patient" {{ $usr->role === 'patient' ? 'selected' : '' }}>Patient
                                                </option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            </section>
        </div>

        <div class="bg-sky-50/70 border border-sky-100 rounded-xl p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-900">Контроль доступа и безопасность</p>
                <p class="text-xs text-slate-500 mt-0.5">Права доступа проверяются на стороне сервера через Middleware
                    EnsureUserHasRole.</p>
            </div>
        </div>
    </div>
@endsection