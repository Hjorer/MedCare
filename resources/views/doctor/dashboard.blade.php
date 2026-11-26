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
            <p class="text-sm text-slate-500 mt-1">{{ $doctor->specialty->name ?? 'Специалист' }} • {{ $doctor->room ?? 'Кабинет не указан' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Всего записей</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $appointments->count() }}</p>
            </div>
            <span class="text-xs font-semibold text-sky-600">В графике</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Ожидают приема</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $appointments->where('status', 'scheduled')->count() }}</p>
            </div>
            <span class="text-xs font-semibold text-amber-500">В очереди</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Завершенные визиты</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $appointments->where('status', 'completed')->count() }}</p>
            </div>
            <span class="text-xs font-semibold text-emerald-600">Выполнено</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 bg-white p-6 rounded-xl border border-slate-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Расписание приемов</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->name }}</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($appointments as $item)
                    <div class="py-3.5 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <span class="text-xs font-semibold text-slate-400 w-12">
                                {{ \Carbon\Carbon::parse($item->appointment_time)->format('H:i') }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $item->patient->name ?? $item->guest_name . ' (Гость)' }}</p>
                                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($item->appointment_date)->format('d.m.Y') }} • {{ $item->service->name ?? 'Консультация' }}</p>
                            </div>
                        </div>
                        @if($item->status === 'completed')
                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Завершен</span>
                        @elseif($item->status === 'in_progress')
                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-sky-100 text-sky-700">Идет прием</span>
                        @elseif($item->status === 'no_show')
                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-50 text-red-600">Неявка</span>
                        @else
                            <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600">Запланирован</span>
                        @endif
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-400">Записей пока нет.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-6 bg-white p-6 rounded-xl border border-slate-200">
            @if($currentAppointment)
                <div class="flex items-start justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Текущий прием</h3>
                        <p class="text-sm font-bold text-slate-800 mt-1">{{ $currentAppointment->patient->name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ \Carbon\Carbon::parse($currentAppointment->appointment_date)->format('d.m.Y') }} в {{ \Carbon\Carbon::parse($currentAppointment->appointment_time)->format('H:i') }} • Карта #МС-{{ $currentAppointment->patient->id }}
                        </p>
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-sky-50 text-sky-700">Активный визит</span>
                </div>

                <form action="{{ route('doctor.appointments.update', $currentAppointment) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="completed">

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Диагноз или код по МКБ-10</label>
                        <input type="text" name="diagnosis" value="{{ $currentAppointment->diagnosis }}" required placeholder="Введите диагноз" class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Клинические заметки и назначения</label>
                        <textarea name="notes" rows="4" placeholder="Опишите жалобы, результаты осмотра и план лечения..." class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $currentAppointment->notes }}</textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-between">
                        <span class="text-xs text-slate-400">Прием будет переведен в статус «Завершен»</span>
                        <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition">
                            Завершить и сохранить
                        </button>
                    </div>
                </form>
            @else
                <div class="py-12 text-center">
                    <p class="text-sm font-bold text-slate-900">Нет активных пациентов на прием</p>
                    <p class="text-xs text-slate-400 mt-1">Все запланированные визиты на текущий момент завершены.</p>
                </div>
            @endif
        </div>
    </div>
