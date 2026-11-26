@extends('layouts.app')

@section('title', 'Онлайн-чат с посетителями')

@section('content')
<div class="space-y-6">
    @if (session('status'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col md:flex-row" style="min-height: 540px;">
        <div class="w-full md:w-1/3 border-b md:border-b-0 md:border-r border-slate-200 flex flex-col shrink-0">
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <h3 class="text-sm font-bold text-slate-900">Диалоги ({{ $chats->count() }})</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Обращения посетителей с сайта</p>
            </div>

            <div class="divide-y divide-slate-100 overflow-y-auto flex-1">
                @forelse($chats as $sessionId => $messages)
                    @php
                        $guestName = $messages->where('sender_type', 'guest')->first()->sender_name ?? 'Посетитель';
                        $lastMessage = $messages->last();
                        $isActive = $activeSession === $sessionId;
                    @endphp
                    <a href="{{ route('operator.chat', ['session' => $sessionId]) }}"
                       class="block p-4 transition {{ $isActive ? 'bg-sky-50 border-l-4 border-sky-600' : 'hover:bg-slate-50' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-900 truncate">{{ $guestName }}</span>
                            <span class="text-[10px] text-slate-400 shrink-0">{{ $lastMessage->created_at->format('H:i') }}</span>
                        </div>
                        <p class="text-xs text-slate-500 truncate mt-1">{{ $lastMessage->message }}</p>
                    </a>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400">
                        Пока нет ни одного обращения в чат.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="w-full md:w-2/3 flex flex-col justify-between bg-slate-50">
            @if($activeSession && $activeMessages->isNotEmpty())
                @php
                    $currentGuest = $activeMessages->where('sender_type', 'guest')->first()->sender_name ?? 'Посетитель';
                @endphp

                <div class="px-6 py-4 bg-white border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $currentGuest }}</h4>
                        <p class="text-[11px] text-slate-400">ID сессии: {{ substr($activeSession, 0, 12) }}...</p>
                    </div>
                    <a href="{{ route('operator.chat', ['session' => $activeSession]) }}" class="text-xs font-medium text-sky-600 hover:underline">
                        Обновить диалог ↻
                    </a>
                </div>

                <div class="p-6 space-y-3 overflow-y-auto flex-1" style="max-height: 380px;">
                    @foreach($activeMessages as $msg)
                        <div class="flex {{ $msg->sender_type === 'operator' ? 'justify-end' : 'justify-start' }}">
                            <div class="px-4 py-2.5 rounded-2xl text-xs shadow-sm {{ $msg->sender_type === 'operator' ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800' }}" style="max-width: 75%;">
                                <div class="flex items-center justify-between gap-4 text-[10px] opacity-75 mb-1">
                                    <span>{{ $msg->sender_name }}</span>
                                    <span>{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <p class="leading-relaxed">{{ $msg->message }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('operator.chat.reply') }}" method="POST" class="p-4 bg-white border-t border-slate-200 flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="session_id" value="{{ $activeSession }}">
                    <input type="text" name="message" required autofocus placeholder="Введите ответ посетителю..." class="flex-1 text-sm rounded-xl border-slate-300 focus:ring-sky-500 focus:border-sky-500">
                    <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-xl transition shrink-0">
                        Отправить ➤
                    </button>
                </form>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
                    <p class="text-sm font-bold text-slate-700">Выберите диалог слева</p>
                    <p class="text-xs text-slate-400 mt-1">Здесь появится история переписки с посетителем сайта.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
