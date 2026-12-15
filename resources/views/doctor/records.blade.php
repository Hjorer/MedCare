@extends('layouts.app')

@section('title', 'Карты пациентов')

@section('content')
    <section id="records" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Карты пациентов</h3>
                <p class="text-xs text-slate-400 mt-0.5">История завершенных приемов и редактирование заключений</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="records-search-input" oninput="filterDoctorRecords()" autocomplete="off"
                    placeholder="Поиск по пациенту..." onfocus="this.placeholder=''"
                    onblur="if(this.value==='') this.placeholder='Поиск по пациенту...'"
                    class="text-xs rounded-lg border-slate-200 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">

                <select id="records-period-filter" onchange="filterDoctorRecords()" style="padding-right: 32px;"
                    class="text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                    <option value="all">За все время</option>
                    <option value="today">За сегодня</option>
                    <option value="week">За неделю (7 дней)</option>
                    <option value="month">За месяц (30 дней)</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-6">Дата</th>
                        <th class="py-3 px-6">Пациент</th>
                        <th class="py-3 px-6">Услуга</th>
                        <th class="py-3 px-6">Статус</th>
                        <th class="py-3 px-6 text-right">Заключение</th>
                    </tr>
                </thead>
                <tbody id="doctor-records-tbody" class="divide-y divide-slate-100 text-xs">
                    @forelse($completedAppointments as $done)
                        @php
                            $patientLabel = $done->patient?->name ?? ($done->guest_name . ' (Гость)');
                            $isoDate = \Carbon\Carbon::parse($done->appointment_date)->format('Y-m-d');
                            $ruDate = \Carbon\Carbon::parse($done->appointment_date)->format('d.m.Y');
                        @endphp
                        <tr id="record-row-{{ $done->id }}" class="doctor-record-row"
                            data-patient="{{ mb_strtolower($patientLabel) }}" data-date="{{ $isoDate }}">
                            <td class="py-4 px-6 font-medium text-slate-500">{{ $ruDate }}</td>
                            <td class="py-4 px-6 font-bold text-slate-900">{{ $patientLabel }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $done->service->name ?? 'Консультация' }}</td>
                            <td class="py-4 px-6">
                                @if($done->status === 'completed')
                                    <span
                                        class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Завершен</span>
                                @else
                                    <span
                                        class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-50 text-red-500">Неявка</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center justify-end gap-3">
                                    <button type="button" id="rec-btn-{{ $done->id }}"
                                        data-diagnosis="{{ $done->diagnosis ?? '' }}" data-notes="{{ $done->notes ?? '' }}"
                                        onclick="viewDoctorNotesModal({{ $done->id }}, '{{ addslashes($patientLabel) }}', '{{ $ruDate }}')"
                                        class="font-medium text-sky-600 hover:underline cursor-pointer">
                                        Смотреть заметки →
                                    </button>

                                    <button type="button"
                                        onclick="editDoctorNotesModal({{ $done->id }}, '{{ addslashes($patientLabel) }}', '{{ $ruDate }}', '{{ route('doctor.appointments.update', $done) }}')"
                                        title="Редактировать заключение"
                                        class="p-1.5 text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-lg transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="records-empty-row">
                            <td colspan="5" class="py-8 px-6 text-center text-slate-400">Завершенных приемов пока нет.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div id="view-notes-modal" style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
        class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Заключение по приему</h3>
                    <p id="view-note-meta" class="text-xs text-slate-400 mt-0.5"></p>
                </div>
                <button type="button"
                    onclick="document.getElementById('view-notes-modal').classList.add('hidden'); document.getElementById('view-notes-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <div class="mt-4 space-y-3 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Диагноз (МКБ-10)</p>
                    <p id="view-note-diagnosis" class="font-bold text-slate-900 mt-1"></p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Клинические заметки и назначения</p>
                    <p id="view-note-text" class="text-slate-700 mt-1 leading-relaxed break-words"></p>
                </div>
            </div>
            <div class="mt-5 pt-3 border-t border-slate-100 flex justify-end">
                <button type="button"
                    onclick="document.getElementById('view-notes-modal').classList.add('hidden'); document.getElementById('view-notes-modal').classList.remove('flex');"
                    class="px-4 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 cursor-pointer">
                    Закрыть
                </button>
            </div>
        </div>
    </div>

    <div id="edit-notes-modal" style="margin-top: 0; top: 0; left: 0; right: 0; bottom: 0;"
        class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Редактировать заключение</h3>
                    <p id="edit-note-meta" class="text-xs text-slate-400 mt-0.5"></p>
                </div>
                <button type="button"
                    onclick="document.getElementById('edit-notes-modal').classList.add('hidden'); document.getElementById('edit-notes-modal').classList.remove('flex');"
                    class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>

            <form id="edit-record-notes-form" onsubmit="saveEditedRecordNotes(event, '{{ csrf_token() }}')"
                class="mt-4 space-y-4 text-xs">
                <input type="hidden" id="edit-note-id">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase mb-1">Диагноз (МКБ-10)</label>
                    <input type="text" id="edit-note-diagnosis" required placeholder="Введите диагноз или код МКБ-10"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase mb-1">Клинические заметки и
                        назначения</label>
                    <textarea id="edit-note-text" rows="4" placeholder="Результаты осмотра и рекомендации..."
                        class="w-full rounded-xl border-slate-200 text-xs p-3 focus:ring-sky-500 focus:border-sky-500"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button"
                        onclick="document.getElementById('edit-notes-modal').classList.add('hidden'); document.getElementById('edit-notes-modal').classList.remove('flex');"
                        class="px-4 py-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 text-white text-xs font-semibold rounded-lg hover:bg-sky-700 cursor-pointer">
                        Сохранить
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/doctor-records.js') }}" data-page-script="1"></script>
@endpush
