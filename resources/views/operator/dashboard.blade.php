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
        <div x-show="modalOpen" style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
            <div x-show="modalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="modalOpen = false"
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
            <div x-show="modalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6 z-10">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Новая запись прием</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Оформление визита оператором регистратуры</p>
                    </div>
                    <button @click="modalOpen = false" type="button"
                        class="text-slate-400 hover:text-slate-700 text-lg font-bold">✕</button>
                </div>
                <form id="op-create-appointment-form" action="{{ route('operator.appointments.store') }}" method="POST"
                    onsubmit="submitOperatorAppointment(event)" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Пациент</label>
                        <select name="patient_id" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Врач и специальность</label>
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
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Дата приема</label>
                            <input type="date" name="appointment_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                                required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Время</label>
                            <select name="appointment_time" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                                <option value="09:00:00">09:00</option>
                                <option value="10:00:00">10:00</option>
                                <option value="11:30:00">11:30</option>
                                <option value="14:00:00">14:00</option>
                                <option value="16:00:00">16:00</option>
                            </select>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <button @click="modalOpen = false" type="button"
                            class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                            Отмена
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                            Создать запись
                        </button>
                    </div>
                </form>
            </div>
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
                <tbody id="op-appointments-tbody" class="divide-y divide-slate-100 text-xs">
                    {{-- ваши строки @forelse($appointments as $item) без изменений --}}
                </tbody>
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
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Новая запись на прием</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Оформление визита оператором регистратуры</p>
                </div>
                <button type="button"
                    onclick="document.getElementById('operator-modal').classList.add('hidden'); document.getElementById('operator-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form action="{{ route('operator.appointments.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div id="op-patient-combobox" class="relative">
                    <label for="op-patient-search" class="block text-xs font-semibold text-slate-700 mb-1">Пациент</label>
                    <input type="hidden" name="patient_id" id="op-patient-id" required>
                    <input type="text" id="op-patient-search" autocomplete="off" required
                        placeholder="Начните вводить ФИО или email..."
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">

                    <ul id="op-patient-suggestions"
                        class="hidden absolute left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-white border border-slate-200 rounded-lg shadow-lg z-20 divide-y divide-slate-100 text-xs">
                        @foreach($patients as $patient)
                            <li data-id="{{ $patient->id }}" data-label="{{ $patient->name }} ({{ $patient->email }})"
                                class="op-patient-option px-3.5 py-2.5 hover:bg-sky-50 cursor-pointer">
                                <span class="font-semibold text-slate-900 block">{{ $patient->name }}</span>
                                <span class="text-[11px] text-slate-400">{{ $patient->email }}</span>
                            </li>
                        @endforeach
                        <li id="op-patient-empty" class="hidden px-3.5 py-2.5 text-slate-400">
                            Пациент не найден
                        </li>
                    </ul>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Врач и специальность</label>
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Дата приема</label>
                        <input type="date" name="appointment_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                            required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Время</label>
                        <select name="appointment_time" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="09:00:00">09:00</option>
                            <option value="10:00:00">10:00</option>
                            <option value="11:30:00">11:30</option>
                            <option value="14:00:00">14:00</option>
                            <option value="16:00:00">16:00</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button"
                        onclick="document.getElementById('operator-modal').classList.add('hidden'); document.getElementById('operator-modal').classList.remove('flex');"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        Создать запись
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection