@extends('layouts.app')

@section('title', 'Мои записи')

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Добрый день, {{ auth()->user()->name }}</h2>
                <p class="text-sm text-slate-500 mt-1">Актуальная информация о ваших приемах и записях.</p>
            </div>
            <a href="#book"
                class="inline-flex items-center px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 shadow-sm">
                + Записаться на прием
            </a>
        </div>

        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Предстоящие записи</h3>
                <a href="#history" class="text-xs font-medium text-sky-600 hover:underline">Смотреть все →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($upcomingAppointments as $appointment)
                    <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-11 h-11 shrink-0 rounded-full bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        @if($appointment->doctor->user->avatar_url)
                                            <img src="{{ $appointment->doctor->user->avatar_url }}" alt=""
                                                class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-5 h-5 opacity-60">
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-sm">{{ $appointment->doctor->user->name }}</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            {{ $appointment->service->name ?? $appointment->doctor->specialty->name }}
                                        </p>
                                    </div>
                                </div>
                                @if($appointment->status === 'scheduled')
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                        Подтверждено
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-amber-50 text-amber-600">
                                        Ожидает
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-start justify-between text-xs">
                                <div>
                                    <p class="font-semibold text-slate-900 capitalize">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->locale('ru')->translatedFormat('D, d M Y') }}
                                    </p>
                                    <p class="text-slate-400 mt-1">{{ $appointment->doctor->room ?? 'Кабинет 204 • 2 этаж' }}
                                    </p>
                                </div>
                                <div class="text-right font-semibold text-slate-900">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }} –
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->addMinutes(30)->format('H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <a href="#book"
                                    class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50">
                                    Перенести
                                </a>
                                <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}"
                                    class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1.5 text-xs font-medium text-red-500 bg-white border border-slate-200 rounded-lg hover:bg-red-50">
                                        Отменить
                                    </button>
                                </form>
                            </div>
                            <a href="#book" class="text-xs font-medium text-sky-600 hover:underline">Детали →</a>
                        </div>
                    </div>
                @empty
                    <div
                        class="md:col-span-2 bg-white p-6 rounded-xl border border-slate-200 text-center text-xs text-slate-500">
                        У вас пока нет предстоящих записей. Воспользуйтесь формой ниже, чтобы выбрать врача и удобное время.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="book" class="bg-white p-6 rounded-xl border border-slate-200">
            <div class="mb-5">
                <h3 class="text-base font-bold text-slate-900">Записаться на прием</h3>
                <p class="text-xs text-slate-500 mt-0.5">Несколько простых шагов до следующего визита к специалисту.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px;" class="mb-6">
                <div id="step-tab-1"
                    class="step-tab px-4 py-2.5 rounded-lg bg-sky-50 text-xs font-semibold text-sky-600 transition">
                    1. Специальность
                </div>
                <div id="step-tab-2"
                    class="step-tab px-4 py-2.5 rounded-lg bg-slate-50 text-xs font-semibold text-slate-700 transition">
                    2. Врач
                </div>
                <div id="step-tab-3"
                    class="step-tab px-4 py-2.5 rounded-lg bg-slate-50 text-xs font-semibold text-slate-700 transition">
                    3. Дата и время
                </div>
            </div>

            <form action="{{ route('patient.appointments.store') }}" method="POST"
                data-booked-slots='@json($bookedSlots ?? [])'>
                @csrf
                <input type="hidden" name="appointment_date" id="selected-date-input"
                    value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <input type="hidden" name="appointment_time" id="selected-time-input" value="09:30:00">

                <div
                    style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; align-items: start;">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">1. Врач</label>
                            <select name="doctor_id" id="doctor-select" required onfocus="activateStep(1)"
                                onchange="onDoctorChange(); activateStep(1);"
                                class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 text-slate-800 focus:border-sky-500 focus:ring-sky-500">
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" data-specialty-id="{{ $doctor->specialty_id }}">
                                        {{ $doctor->user->name }} ({{ $doctor->specialty->name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">2. Услуга врача</label>
                            <select name="service_id" id="service-select" onfocus="activateStep(2)"
                                onchange="updateFee(); activateStep(2);"
                                class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 text-slate-800 focus:border-sky-500 focus:ring-sky-500">
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-specialty-id="{{ $service->specialty_id }}"
                                        data-price="{{ number_format($service->price, 0, ',', ' ') }}">
                                        {{ $service->name }} ({{ number_format($service->price, 0, ',', ' ') }} ₽)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-slate-900 capitalize">
                                {{ \Carbon\Carbon::now()->locale('ru')->translatedFormat('F Y') }}
                            </span>
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span>‹</span>
                                <span>›</span>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px;"
                            class="text-center">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    $dayObj = \Carbon\Carbon::now()->addDays($i)->locale('ru');
                                    $isFirst = ($i === 1);
                                @endphp
                                <div>
                                    <div class="text-[11px] text-slate-400 mb-1.5 capitalize">
                                        {{ $dayObj->translatedFormat('D') }}
                                    </div>
                                    <button type="button"
                                        onclick="selectBookingDate(this, '{{ $dayObj->format('Y-m-d') }}', '{{ $dayObj->translatedFormat('d M Y') }}')"
                                        class="date-btn w-full py-2.5 rounded-xl text-xs font-bold transition {{ $isFirst ? 'bg-sky-600 text-white' : 'bg-slate-50 text-slate-700 hover:bg-slate-100' }}">
                                        {{ $dayObj->format('d') }}
                                    </button>
                                </div>
                            @endfor
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3">Время указано по местному часовому поясу (UTC+5)</p>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-slate-900 mb-3">Доступное время</span>
                        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px;">
                            @foreach(['09:30' => '09:30:00', '10:30' => '10:30:00', '11:00' => '11:00:00', '14:00' => '14:00:00', '14:30' => '14:30:00', '15:30' => '15:30:00'] as $label => $val)
                                <button type="button" data-time="{{ $val }}"
                                    onclick="selectBookingTime(this, '{{ $val }}', '{{ $label }}')"
                                    class="time-btn py-2 px-2 rounded-xl border text-xs font-semibold transition {{ $label === '09:30' ? 'border-sky-500 bg-sky-50 text-sky-600' : 'border-slate-200 bg-white text-slate-700 hover:border-sky-300' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                        <p class="text-xs text-slate-500 mt-3">
                            Стоимость консультации: <span id="fee-display"
                                class="font-bold text-slate-900">{{ isset($services[0]) ? number_format($services[0]->price, 0, ',', ' ') : '2 500' }}
                                ₽</span>
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                    <p class="text-xs text-slate-500">
                        Выбрано: <span id="summary-date"
                            class="font-semibold text-slate-800">{{ \Carbon\Carbon::now()->addDay()->locale('ru')->translatedFormat('d M Y') }}</span>
                        в <span id="summary-time" class="font-semibold text-slate-800">09:30</span>
                    </p>
                    <button type="submit"
                        class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                        Подтвердить запись →
                    </button>
                </div>
            </form>

        </section>

        <section id="history" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Прошедшие визиты</h3>
                <button type="button" onclick="downloadMedicalHistory()"
                    class="text-xs font-medium text-sky-600 hover:underline cursor-pointer">
                    Скачать историю ↓
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-6">Дата</th>
                            <th class="py-3 px-6">Врач</th>
                            <th class="py-3 px-6">Услуга</th>
                            <th class="py-3 px-6">Статус</th>
                            <th class="py-3 px-6 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($pastAppointments as $visit)
                            <tr class="patient-history-row"
                                data-date="{{ \Carbon\Carbon::parse($visit->appointment_date)->format('d.m.Y') }}"
                                data-doctor="{{ $visit->doctor->user->name }}"
                                data-service="{{ $visit->service->name ?? 'Консультация специалиста' }}"
                                data-diagnosis="{{ $visit->diagnosis ?? 'Диагноз не указан' }}"
                                data-notes="{{ $visit->notes ?? 'Клинические заметки отсутствуют.' }}">
                                <td class="py-4 px-6 font-medium text-slate-500">
                                    {{ \Carbon\Carbon::parse($visit->appointment_date)->locale('ru')->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-900">{{ $visit->doctor->user->name }}</td>
                                <td class="py-4 px-6 text-slate-600">{{ $visit->service->name ?? 'Консультация специалиста' }}
                                </td>
                                <td class="py-4 px-6">
                                    @if($visit->status === 'completed')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Завершен</span>
                                    @elseif($visit->status === 'cancelled')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-50 text-red-500">Отменен</span>
                                    @elseif($visit->status === 'pending')
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-amber-50 text-amber-600">Ожидает</span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600">{{ $visit->status }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button"
                                        onclick="openRecordModal('{{ addslashes($visit->doctor->user->name) }}', '{{ \Carbon\Carbon::parse($visit->appointment_date)->format('d.m.Y') }}', '{{ addslashes($visit->diagnosis ?? 'Диагноз не указан') }}', '{{ addslashes($visit->notes ?? 'Клинические заметки отсутствуют.') }}')"
                                        class="font-medium text-sky-600 hover:underline cursor-pointer">
                                        Открыть карту
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-6 text-center text-slate-400">История прошедших визитов пока
                                    пуста.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span>Показано {{ $pastAppointments->firstItem() ?? 0 }}–{{ $pastAppointments->lastItem() ?? 0 }} из
                    {{ $pastAppointments->total() }} визитов</span>
                <div class="flex items-center gap-2">
                    <a href="{{ $pastAppointments->previousPageUrl() ?? '#' }}" class="px-1.5 hover:text-slate-700">‹</a>
                    <span class="font-bold text-slate-900">{{ $pastAppointments->currentPage() }}</span>
                    <a href="{{ $pastAppointments->nextPageUrl() ?? '#' }}" class="px-1.5 hover:text-slate-700">›</a>
                </div>
            </div>
        </section>

        <div id="record-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Электронная медицинская карта</h3>
                        <p id="rec-meta" class="text-xs text-slate-400 mt-0.5"></p>
                    </div>
                    <button type="button"
                        onclick="document.getElementById('record-modal').classList.add('hidden'); document.getElementById('record-modal').classList.remove('flex');"
                        class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
                </div>
                <div class="mt-4 space-y-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">Диагноз (МКБ-10)</p>
                        <p id="rec-diagnosis" class="font-bold text-slate-900 mt-1"></p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">Назначения и рекомендации</p>
                        <p id="rec-notes" class="text-slate-700 mt-1 leading-relaxed"></p>
                    </div>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100 flex justify-end">
                    <button type="button"
                        onclick="document.getElementById('record-modal').classList.add('hidden'); document.getElementById('record-modal').classList.remove('flex');"
                        class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 cursor-pointer">
                        Закрыть
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/patient-dashboard.js') }}" data-page-script="1"></script>
@endpush