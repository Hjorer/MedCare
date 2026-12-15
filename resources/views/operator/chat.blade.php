@extends('layouts.app')

@section('title', 'Онлайн-чат с посетителями')

@section('content')
    <div class="space-y-4">
        @if (session('status'))
            <div style="padding: 14px 20px; background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;"
                class="rounded-xl text-sm font-semibold flex items-center gap-2.5 shadow-2xs">
                <span>✓</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 320px minmax(0, 1fr); height: calc(100vh - 150px); min-height: 520px;"
            class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="border-r border-slate-200 flex flex-col bg-white overflow-hidden">
                <div class="p-4 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">Диалоги ({{ $chats->count() }})</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Обращения с сайта и кабинетов</p>
                </div>

                <div class="divide-y divide-slate-100 overflow-y-auto overflow-x-hidden flex-1">
                    @forelse($chats as $sessionId => $messages)
                        @php
                            $guestName = optional($messages->where('sender_type', 'guest')->first())->sender_name ?? 'Посетитель';
                            $lastMessage = $messages->last();
                            $isActive = $activeSession === $sessionId;
                        @endphp
                        <div id="chat-item-{{ $sessionId }}"
                            style="{{ $isActive ? 'background-color: #F0F9FF; border-left: 3px solid #0284C7;' : '' }}"
                            class="op-chat-item flex items-center justify-between gap-2 px-4 py-3.5 hover:bg-slate-50 transition cursor-pointer">
                            <div onclick="switchOperatorChat('{{ $sessionId }}', '{{ addslashes($guestName) }}')"
                                class="min-w-0 flex-1 block">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $guestName }}</span>
                                    <span class="font-normal text-[10px] text-slate-400">#{{ substr($sessionId, 0, 6) }}</span>
                                    <span
                                        class="text-[10px] text-slate-400 shrink-0">{{ optional($lastMessage?->created_at)->format('H:i') ?? '' }}</span>
                                </div>
                                <p class="text-xs text-slate-500 truncate mt-1">{{ $lastMessage?->message ?? '' }}</p>
                            </div>
                            <button type="button"
                                onclick="ajaxDeleteChat(this, '{{ route('operator.chat.destroy', $sessionId) }}', '{{ csrf_token() }}', '{{ $sessionId }}')"
                                title="Удалить чат" class="del-chat-btn shrink-0 ml-1">
                                <svg class="icon-cross w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <svg class="icon-trash w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Обращений пока нет.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-col justify-between bg-slate-50/60 overflow-hidden min-w-0">
                @if($activeSession && $activeMessages->isNotEmpty())
                    @php
                        $currentGuest = optional($activeMessages->where('sender_type', 'guest')->first())->sender_name ?? 'Посетитель';
                    @endphp

                    <div class="px-6 py-4 bg-white border-b border-slate-200 flex items-center gap-2">
                        <h4 id="op-active-guest-name" class="text-sm font-bold text-slate-900 truncate">{{ $currentGuest }}</h4>
                        <span id="op-active-guest-id"
                            class="text-xs text-slate-400 font-medium">#{{ substr($activeSession, 0, 6) }}</span>
                    </div>



                    <div id="operator-chat-feed" data-session="{{ $activeSession }}" data-count="{{ $activeMessages->count() }}"
                        class="p-6 overflow-y-auto flex-1">
                        @foreach($activeMessages as $msg)
                            @php $isOp = ($msg->sender_type === 'operator'); @endphp
                            <div style="margin-bottom: 12px;" class="flex {{ $isOp ? 'justify-end' : 'justify-start' }}">
                                <div style="max-width: 70%;"
                                    class="px-4 py-3 rounded-2xl text-xs {{ $isOp ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-800' }}">
                                    <div class="flex items-center justify-between gap-4 text-[10px] opacity-75 mb-1">
                                        <span class="font-semibold">{{ $msg->sender_name }}</span>
                                        <span>{{ $msg->created_at?->format('H:i') ?? '' }}</span>
                                    </div>
                                    <p class="leading-relaxed break-words">{{ $msg->message }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form id="op-reply-form" onsubmit="sendOperatorReply(event)"
                        data-reply-url="{{ route('operator.chat.reply') }}" data-csrf="{{ csrf_token() }}" autocomplete="off"
                        class="p-4 bg-white border-t border-slate-200 flex items-center gap-3">
                        <input type="text" id="op-reply-input" autocomplete="off" autofocus placeholder="Написать сообщение..."
                            class="flex-1 text-xs rounded-xl border-slate-200 px-4 py-2.5 focus:ring-sky-500 focus:border-sky-500">
                        <button type="submit"
                            class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-xl transition shrink-0">
                            Отправить ➤
                        </button>
                    </form>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
                        <p class="text-sm font-bold text-slate-700">Нет активных клиентов</p>
                        <p class="text-xs text-slate-400 mt-1">Когда посетитель напишет в чат на сайте, диалог появится в списке
                            слева.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <link rel="stylesheet" href="{{ asset('css/operator-chat.css') }}">
    <script src="{{ asset('js/operator-chat.js') }}" data-page-script="1"></script>
@endpush
