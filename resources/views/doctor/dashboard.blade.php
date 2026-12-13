@extends('layouts.app')

@section('title', 'Расписание на день')

@section('content')
<div class="space-y-8">
    @if (session('status'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Ваш рабочий день</h2>
            <p class="text-sm text-slate-500 mt-1">{{ $doctor->specialty->name ?? 'Специалист' }} • {{ $doctor->room ?? 'Внимание к каждому пациенту' }}</p>
        </div>
        <button type="button" onclick="document.getElementById('doctor-add-modal').classList.remove('hidden'); document.getElementById('doctor-add-modal').classList.add('flex');" class="inline-flex items-center px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 shadow-sm">
            + Добавить запись
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Записей на сегодня</p>
            <div class="flex items-baseline justify-between mt-3">
                <p class="text-3xl font-bold text-slate-900">{{ str_pad($appointments->count(), 2, '0', STR_PAD_LEFT) }}</p>
                <span class="text-xs font-medium text-sky-600">Осталось {{ $appointments->where('status', 'scheduled')->count() }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Ожидают приема</p>
            <div class="flex items-baseline justify-between mt-3">
                <p class="text-3xl font-bold text-slate-900">{{ str_pad($appointments->where('status', 'scheduled')->count(), 2, '0', STR_PAD_LEFT) }}</p>
                <span class="text-xs font-medium text-amber-500">Ожидание ~8 мин</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Завершенные визиты</p>
            <div class="flex items-baseline justify-between mt-3">
                <p class="text-3xl font-bold text-slate-900">{{ str_pad($appointments->where('status', 'completed')->count(), 2, '0', STR_PAD_LEFT) }}</p>
                <span class="text-xs font-medium text-emerald-600">По графику</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 bg-white p-6 rounded-xl border border-slate-200">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Расписание на день</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ auth()->user()->name }}</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium text-slate-700 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                    <span class="text-slate-400">‹</span>
                    <span>Сегодня</span>
                    <span class="text-slate-400">›</span>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($appointments as $item)
                    @php
                        $cardStyle = match($item->status) {
                            'completed' => 'background-color: #ECFDF5; border: 1px solid #D1FAE5;',
                            'in_progress' => 'background-color: #F0F9FF; border: 1px solid #E0F2FE;',
                            'no_show' => 'background-color: #FEF2F2; border: 1px solid #FEE2E2;',
                            default => 'background-color: #F8FAFC; border: 1px solid #F1F5F9;',
                        };
                        $statusColor = match($item->status) {
                            'completed' => 'color: #059669;',
                            'in_progress' => 'color: #0284C7;',
                            'no_show' => 'color: #EF4444;',
                            default => 'color: #334155;',
                        };
                        $statusLabel = match($item->status) {
                            'completed' => 'Завершен',
                            'in_progress' => 'Идет прием',
                            'no_show' => 'Неявка',
                            default => 'Запланирован',
                        };
                    @endphp
                    <div style="margin-bottom: 12px;" class="flex items-center gap-4">
                        <span class="text-xs font-medium text-slate-400 w-11 shrink-0">
                            {{ \Carbon\Carbon::parse($item->appointment_time)->format('H:i') }}
                        </span>
                        <div style="{{ $cardStyle }}" class="flex-1 px-4 py-3 rounded-xl flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-900">{{ $item->patient?->name ?? $item->guest_name . ' (Гость)' }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->service->name ?? 'Консультация' }}</p>
                        </div>
                            <span style="{{ $statusColor }}" class="text-xs font-semibold">{{ $statusLabel }}</span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-400">Записей на сегодня пока нет.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-6 bg-white p-6 rounded-xl border border-slate-200">
            @if($currentAppointment)
                <div class="flex items-start justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Текущий прием</h3>
                        <p class="text-sm font-bold text-slate-900 mt-2">{{ $currentAppointment->patient?->name ?? $currentAppointment->guest_name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ \Carbon\Carbon::parse($currentAppointment->appointment_date)->format('d.m.Y') }} • Карта #МС-{{ $currentAppointment->id }}
                        </p>
                    </div>
                    <span class="px-3 py-1 text-[11px] font-semibold rounded-full bg-sky-50 text-sky-600">
                        {{ $currentAppointment->status === 'in_progress' ? 'Идет прием' : 'Ожидает' }}
                    </span>
                </div>

                <form action="{{ route('doctor.appointments.update', $currentAppointment) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="completed">

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Диагноз или код по МКБ-10</label>
                        <input type="text" name="diagnosis" value="{{ $currentAppointment->diagnosis }}" required placeholder="Введите диагноз или код МКБ-10" class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Клинические заметки</label>
                        <textarea name="notes" rows="4" placeholder="Добавьте симптомы, результаты осмотра и план лечения..." class="w-full rounded-xl border-slate-200 text-xs p-3.5 focus:border-sky-500 focus:ring-sky-500">{{ $currentAppointment->notes }}</textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-between">
                        <span class="text-xs text-slate-400">Доступно только лечащему врачу</span>
                        <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition">
                            Сохранить заметки
                        </button>
                    </div>
                </form>
            @else
                <div class="py-16 text-center">
                    <p class="text-sm font-bold text-slate-900">Нет активных приемов</p>
                    <p class="text-xs text-slate-400 mt-1">Все запланированные пациенты уже приняты.</p>
                </div>
            @endif
        </div>
    </div>
            <section id="queue" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Очередь пациентов</h3>
                <p class="text-xs text-slate-400 mt-0.5">Обновляется в реальном времени</p>
            </div>
            <div class="flex items-center gap-3">
                <select id="status-filter" onchange="filterQueue(this.value)" style="padding-right: 32px;" class="text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="all">Все статусы</option>
                    <option value="scheduled">Запланирован</option>
                    <option value="in_progress">Идет прием</option>
                    <option value="completed">Завершен</option>
                    <option value="no_show">Неявка</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-6">Время</th>
                        <th class="py-3 px-6">Пациент</th>
                        <th class="py-3 px-6">Тип визита</th>
                        <th class="py-3 px-6">Статус</th>
                        <th class="py-3 px-6 text-right">Действие</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($appointments as $row)
                        @php
                            $selectStyle = match($row->status) {
                                'completed' => 'bg-emerald-50 text-emerald-600',
                                'in_progress' => 'bg-sky-50 text-sky-600',
                                'no_show' => 'bg-red-50 text-red-500',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $actionLabel = match($row->status) {
                                'completed' => 'Смотреть заметки →',
                                'in_progress' => 'Добавить заметки →',
                                default => 'Открыть прием →',
                            };
                        @endphp
                        <tr class="queue-row" data-status="{{ $row->status }}">
                            <td class="py-4 px-6 font-medium text-slate-500">
                                {{ \Carbon\Carbon::parse($row->appointment_time)->format('H:i') }}
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900">{{ $row->patient?->name ?? $row->guest_name . ' (Гость)' }}</p>
                                <p class="text-[11px] text-slate-400">#МС-{{ 1018 + $row->id }}</p>
                            </td>
                            <td class="py-4 px-6 text-slate-600">{{ $row->service->name ?? 'Консультация' }}</td>
                            <td class="py-4 px-6">
                                <form action="{{ route('doctor.appointments.update', $row) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" style="padding-right: 28px;" class="text-[11px] font-semibold rounded-lg pl-3 py-1.5 border-none focus:ring-sky-500 {{ $selectStyle }}">
                                        <option value="scheduled" {{ $row->status === 'scheduled' ? 'selected' : '' }}>Запланирован</option>
                                        <option value="in_progress" {{ $row->status === 'in_progress' ? 'selected' : '' }}>Идет прием</option>
                                        <option value="completed" {{ $row->status === 'completed' ? 'selected' : '' }}>Завершен</option>
                                        <option value="no_show" {{ $row->status === 'no_show' ? 'selected' : '' }}>Неявка</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('doctor.dashboard', ['appointment_id' => $row->id]) }}" class="font-medium text-sky-600 hover:underline">
                                    {{ $actionLabel }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-6 text-center text-slate-400">Очередь пациентов на сегодня пуста.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-400">
            <span>Показано {{ $appointments->count() }} из {{ $appointments->count() }} записей</span>
            <span class="text-[11px] text-slate-400">Статусы: Запланирован • Идет прием • Завершен • Неявка</span>
            <div class="flex items-center gap-2">
                <span class="px-1.5">‹</span>
                <span class="font-bold text-slate-900">1</span>
                <span class="px-1.5">›</span>
            </div>
        </div>
    </section>

    <div id="doctor-add-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Новая запись пациента</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Назначение повторного или дополнительного приема</p>
                </div>
                <button type="button" onclick="document.getElementById('doctor-add-modal').classList.add('hidden'); document.getElementById('doctor-add-modal').classList.remove('flex');" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>

            <form action="{{ route('doctor.appointments.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Пациент</label>
                    <select name="patient_id" required class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Услуга</label>
                    <select name="service_id" class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Дата</label>
                        <input type="date" name="appointment_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Время</label>
                        <select name="appointment_time" required class="w-full rounded-lg border-slate-300 text-xs focus:ring-sky-500 focus:border-sky-500">
                            <option value="09:00:00">09:00</option>
                            <option value="10:30:00">10:30</option>
                            <option value="12:00:00">12:00</option>
                            <option value="14:30:00">14:30</option>
                            <option value="16:00:00">16:00</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('doctor-add-modal').classList.add('hidden'); document.getElementById('doctor-add-modal').classList.remove('flex');" class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                        Отмена
                    </button>
                    <button type="submit" class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700">
                        Записать пациента
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function filterQueue(status) {
        document.querySelectorAll('.queue-row').forEach(row => {
            if (status === 'all' || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
