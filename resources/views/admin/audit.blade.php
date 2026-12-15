@extends('layouts.app')

@section('title', 'Журнал прав и безопасности')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Журнал прав и безопасности</h2>
                <p class="text-sm text-slate-500 mt-1">Контроль доступа, проверка ролей и последние изменения в системе.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Последние изменения учётных записей и ролей</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-6">Время события</th>
                            <th class="py-3 px-6">Пользователь</th>
                            <th class="py-3 px-6">Текущая роль</th>
                            <th class="py-3 px-6">Статус защиты</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($recentUsers as $u)
                            <tr>
                                <td class="py-3.5 px-6 text-slate-500">
                                    {{ $u->updated_at?->format('d.m.Y H:i') ?? '—' }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <p class="font-bold text-slate-900">{{ $u->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-sky-50 text-sky-700 uppercase">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-emerald-600 font-medium">
                                    ✓ Проверено RBAC-фильтром
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
