@extends('layouts.app')

@section('title', 'Регистратура клиники')

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Рабочее место оператора</h2>
                <p class="text-sm text-slate-500 mt-1">Управление общим расписанием и запись пациентов по телефону.</p>
            </div>
            <button type="button"
                onclick="document.getElementById('operator-modal').classList.remove('hidden'); document.getElementById('operator-modal').classList.add('flex');"
                class="inline-flex items-center px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 shadow-sm">
                + Записать пациента
            </button>
        </div>
        <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Все записи клиники</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Общий журнал регистратуры</p>
                </div>
                <span id="op-appointments-total" class="text-xs font-semibold text-sky-600">
                    Всего: {{ $appointments->total() }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-6">Дата и время</th>
                            <th class="py-3 px-6">Пациент</th>
                            <th class="py-3 px-6">Врач</th>
                            <th class="py-3 px-6">Статус</th>
                            <th class="py-3 px-6 text-right">Действие</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($appointments as $item)
                            <tr>
                                <td class="py-4 px-6 font-semibold text-slate-900">
                                    {{ \Carbon\Carbon::parse($item->appointment_date)->format('d.m.Y') }} •
                                    {{ \Carbon\Carbon::parse($item->appointment_time)->format('H:i') }}
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-900">
                                        {{ $item->patient?->name ?? $item->guest_name . ' (Гость)' }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ $item->patient?->email ?? $item->guest_phone }}
                                    </p>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-medium text-slate-800">{{ $item->doctor->user->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $item->doctor->specialty->name }}</p>
                                </td>
                                <td class="py-4 px-6">
                                    @if($item->status === 'completed')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Завершен</span>
                                    @elseif($item->status === 'scheduled')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-sky-50 text-sky-700">Подтверждено</span>
                                    @elseif($item->status === 'cancelled')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-50 text-red-600">Отменен</span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-amber-50 text-amber-600">Ожидает</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right space-x-3">
                                    @if($item->status === 'pending')
                                        <form action="{{ route('operator.appointments.confirm', $item) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="font-medium text-emerald-600 hover:underline">Подтвердить</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('operator.appointments.destroy', $item) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-500 hover:underline">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-6 text-center text-slate-400">Записей пока нет.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div id="op-appointments-pagination">
                @if($appointments->hasPages())
                    <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                        <span>Показано {{ $appointments->firstItem() ?? 0 }}–{{ $appointments->lastItem() ?? 0 }} из
                            {{ $appointments->total() }}</span>
                        <div class="flex items-center gap-3">
                            @if($appointments->onFirstPage())
                                <span class="opacity-40">← Назад</span>
                            @else
                                <a href="{{ $appointments->previousPageUrl() }}"
                                    class="op-page-link text-slate-600 hover:text-sky-600 font-medium">← Назад</a>
                            @endif

                            <span class="font-bold text-slate-900">{{ $appointments->currentPage() }} /
                                {{ $appointments->lastPage() }}</span>

                            @if($appointments->hasMorePages())
                                <a href="{{ $appointments->nextPageUrl() }}"
                                    class="op-page-link text-slate-600 hover:text-sky-600 font-medium">Вперед →</a>
                            @else
                                <span class="opacity-40">Вперед →</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </section>
        <section id="schedule" class="bg-white p-6 rounded-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-4">График работы специалистов</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($doctors as $doc)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="font-bold text-sm text-slate-900">{{ $doc->user->name }}</p>
                        <p class="text-xs font-medium text-sky-600 mt-0.5">{{ $doc->specialty->name }}</p>
                        <p class="text-xs text-slate-500 mt-2">{{ $doc->room }} • {{ $doc->schedule }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    <div id="operator-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div style="width: 100%; max-width: 460px;" class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Новая запись на прием</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Оформление визита оператором регистратуры</p>
                </div>
                <button type="button"
                    onclick="document.getElementById('operator-modal').classList.add('hidden'); document.getElementById('operator-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
            </div>

            <form action="{{ route('operator.appointments.store') }}" method="POST" novalidate
                class="mt-4 space-y-4 text-xs">
                @csrf

                <div id="op-patient-error-banner"
                    class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 font-medium text-xs">
                    Пациент не найден. Выберите пациента из выпадающего списка.
                </div>

                <div id="op-patient-combobox" style="position: relative; width: 100%;">
                    <label class="block font-medium text-slate-600 mb-1">Пациент</label>
                    <input type="hidden" name="patient_id" id="op-patient-id">
                    <input type="search" id="op-patient-search" name="q_patient_lookup_{{ uniqid() }}" autocomplete="off"
                        autocorrect="off" autocapitalize="off" spellcheck="false"
                        placeholder="Введите ФИО или логин пациента..." style="width: 100%;"
                        class="rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">

                    <div id="op-patient-suggestions"
                        style="position: absolute; left: 0; right: 0; top: calc(100% + 4px); width: 100%; max-height: 195px; overflow-y: auto; z-index: 80; background-color: #ffffff;"
                        class="hidden border border-slate-200 rounded-xl shadow-xl divide-y divide-slate-100">
                        @foreach($patients as $p)
                            <button type="button" data-id="{{ $p->id }}" data-label="{{ $p->name }} ({{ $p->email }})"
                                class="op-patient-option w-full text-left px-3.5 py-2.5 hover:bg-sky-50 transition flex flex-col cursor-pointer bg-white">
                                <span class="font-bold text-slate-800">{{ $p->name }}</span>
                                <span class="text-[11px] text-slate-400">{{ $p->email }}</span>
                            </button>
                        @endforeach
                        <div id="op-patient-empty" class="hidden px-3.5 py-2.5 text-red-500 font-medium bg-white">
                            Совпадений не найдено
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-600 mb-1">Врач</label>
                    <select name="doctor_id" id="op-doctor-select" required onchange="onOpDoctorChange()"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3">
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}" data-specialty-id="{{ $d->specialty_id }}">
                                {{ $d->user->name }} — {{ $d->specialty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-600 mb-1">Услуга</label>
                    <select name="service_id" id="op-service-select"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3">
                        @foreach($services as $s)
                            <option value="{{ $s->id }}" data-specialty-id="{{ $s->specialty_id }}">
                                {{ $s->name }} ({{ number_format($s->price, 0, ',', ' ') }} ₽)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; align-items: start;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Дата приема</label>
                        <input type="date" name="appointment_date" required value="{{ date('Y-m-d') }}"
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Время</label>
                        <select name="appointment_time" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3">
                            <option value="09:00:00">09:00</option>
                            <option value="10:00:00">10:00</option>
                            <option value="11:00:00">11:00</option>
                            <option value="12:00:00">12:00</option>
                            <option value="14:00:00">14:00</option>
                            <option value="15:00:00">15:00</option>
                            <option value="16:00:00">16:00</option>
                        </select>
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button"
                        onclick="document.getElementById('operator-modal').classList.add('hidden'); document.getElementById('operator-modal').classList.remove('flex');"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 cursor-pointer">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-sky-600 rounded-lg hover:bg-sky-700 cursor-pointer">
                        Создать запись
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/operator-dashboard.js') }}" data-page-script="1"></script>
@endpush