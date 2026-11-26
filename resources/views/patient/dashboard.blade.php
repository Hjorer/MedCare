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
        <a href="#book" class="inline-flex items-center px-4 py-2.5 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700 shadow-sm">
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
                            <div class="flex items-center space-x-3">
                                <div class="w-11 h-11 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $appointment->doctor->user->name }}</h4>
                                    <p class="text-xs text-slate-500">{{ $appointment->service->name ?? $appointment->doctor->specialty->name }}</p>
                                </div>
                            </div>
                            @if($appointment->status === 'scheduled')
                                <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                    Подтверждено
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-amber-50 text-amber-600">
                                    Ожидает подтверждения
                                </span>
                            @endif

                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}</p>
                                <p class="text-slate-400 mt-0.5">{{ $appointment->doctor->room ?? 'Кабинет уточняется' }}</p>
                            </div>
                            <div class="text-right font-semibold text-slate-900">
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50/50 border border-red-100 rounded-lg hover:bg-red-50">
                                Отменить запись
                            </button>
                        </form>
                        <span class="text-xs font-semibold text-slate-700">
                            {{ $appointment->service ? number_format($appointment->service->price, 0, ',', ' ') . ' ₽' : '' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-white p-6 rounded-xl border border-slate-200 text-center text-sm text-slate-500">
                    У вас пока нет предстоящих записей. Выберите врача ниже, чтобы записаться на прием.
                </div>
            @endforelse
        </div>
    </section>
    <section id="book" class="bg-white p-6 rounded-xl border border-slate-200">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Записаться на прием</h3>
            <p class="text-xs text-slate-500 mt-0.5">Выберите врача, услугу, удобную дату и время визита.</p>
        </div>

        <form action="{{ route('patient.appointments.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Врач и специальность</label>
                    <select name="doctor_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">
                                {{ $doctor->user->name }} ({{ $doctor->specialty->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Услуга</label>
                    <select name="service_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->name }} — {{ number_format($service->price, 0, ',', ' ') }} ₽
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Дата приема</label>
                    <input type="date" name="appointment_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Время приема</label>
                    <select name="appointment_time" required class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="09:00:00">09:00</option>
                        <option value="09:30:00">09:30</option>
                        <option value="10:30:00">10:30</option>
                        <option value="11:00:00">11:00</option>
                        <option value="14:00:00">14:00</option>
                        <option value="15:30:00">15:30</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-400">После подтверждения запись сразу появится в расписании врача.</p>
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition">
                    Подтвердить запись →
                </button>
            </div>
        </form>
    </section>

    <section id="history" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">История визитов</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-6">Дата</th>
                        <th class="py-3 px-6">Врач</th>
                        <th class="py-3 px-6">Услуга</th>
                        <th class="py-3 px-6">Статус</th>
                        <th class="py-3 px-6">Заключение врача</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($pastAppointments as $visit)
                        <tr>
                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ \Carbon\Carbon::parse($visit->appointment_date)->format('d.m.Y') }}
                            </td>
                            <td class="py-4 px-6 text-slate-700">{{ $visit->doctor->user->name }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $visit->service->name ?? 'Консультация' }}</td>
                            <td class="py-4 px-6">
                                @if($visit->status === 'completed')
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Завершен</span>
                                @elseif($visit->status === 'cancelled')
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-50 text-red-600">Отменен</span>
                                @else
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600">{{ $visit->status }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                {{ $visit->diagnosis ? $visit->diagnosis . ($visit->notes ? ' — ' . $visit->notes : '') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-6 text-center text-slate-400">История визитов пока пуста.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3 border-t border-slate-100">
            {{ $pastAppointments->links() }}
        </div>
    </section>
</div>
@endsection