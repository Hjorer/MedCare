@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
    @php
        $user = auth()->user();
        $roleLabels = [
            'patient' => 'Пациент',
            'doctor' => 'Врач',
            'operator' => 'Оператор',
            'admin' => 'Администратор',
        ];
    @endphp

    <div style="width: 100%; display: flex; flex-direction: column; gap: 24px;">
        <div style="padding: 28px;" class="bg-white rounded-2xl border border-slate-200">
            <div id="profile-view-wrapper">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 20px;"
                    class="border-b border-slate-100">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div id="profile-avatar-box" style="width: 64px; height: 64px; flex-shrink: 0;"
                            class="rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-7 h-7 opacity-50">
                            @endif
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h2 id="profile-header-name" class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-sky-50 text-sky-700">
                                    {{ $roleLabels[$user->role] ?? $user->role }}
                                </span>
                            </div>
                            <p id="profile-header-email" class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>
                        </div>
                    </div>

                    <button type="button" id="profile-edit-toggle"
                        class="px-4 py-2 text-xs font-semibold text-sky-600 bg-sky-50 hover:bg-sky-100 rounded-xl transition cursor-pointer shrink-0">
                        Редактировать
                    </button>
                </div>

                <div id="profile-view-block"
                    style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 20px;"
                    class="text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">ФИО</p>
                        <p id="profile-view-name" class="font-bold text-slate-900 mt-1 text-sm">{{ $user->name }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">Электронная почта</p>
                        <p id="profile-view-email" class="font-bold text-slate-900 mt-1 text-sm">{{ $user->email }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">Пол</p>
                        <p id="profile-view-gender" class="font-bold text-slate-900 mt-1 text-sm">{{ $user->gender_label }}
                        </p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase">Дата рождения</p>
                        <p id="profile-view-birth" class="font-bold text-slate-900 mt-1 text-sm">
                            @if($user->birth_date)
                                {{ \Carbon\Carbon::parse($user->birth_date)->format('d.m.Y') }} ({{ $user->age }} лет)
                            @else
                                Не указана
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <form id="profile-info-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                class="hidden space-y-5 text-xs">
                @csrf
                <input type="hidden" name="remove_avatar" id="profile-remove-avatar" value="0">

                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Редактирование профиля</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Обновите личные данные и фотографию учётной записи</p>
                </div>

                <div
                    class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div id="profile-form-preview" style="width: 52px; height: 52px;"
                            class="rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('icons/profile icon.svg') }}" alt="" class="w-6 h-6 opacity-50">
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">Фотография профиля</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">JPG, PNG или WEBP до 3 МБ</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <label
                            class="px-3.5 py-2 bg-white border border-slate-200 hover:border-sky-300 text-slate-700 hover:text-sky-600 font-semibold rounded-lg transition cursor-pointer">
                            <span>Загрузить фото</span>
                            <input type="file" name="avatar" id="profile-avatar-input"
                                accept="image/jpeg,image/png,image/webp" class="hidden">
                        </label>

                        <button type="button" id="profile-delete-avatar-btn"
                            class="{{ $user->avatar_url ? '' : 'hidden' }} px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-lg transition cursor-pointer">
                            Удалить фото
                        </button>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">ФИО</label>
                        <input type="text" id="profile-name" name="name" value="{{ $user->name }}" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                        <p id="profile-name-error" class="hidden text-[11px] text-red-500 mt-1"></p>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Email</label>
                        <input type="email" id="profile-email" name="email" value="{{ $user->email }}" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                        <p id="profile-email-error" class="hidden text-[11px] text-red-500 mt-1"></p>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Пол</label>
                        <select id="profile-gender" name="gender">
                            <option value="" {{ !$user->gender ? 'selected' : '' }}>Не указан</option>
                            <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Мужской</option>
                            <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Женский</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Дата рождения</label>
                        <input type="date" id="profile-birth-date" name="birth_date"
                            value="{{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '' }}">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold rounded-xl transition cursor-pointer">
                        Сохранить изменения
                    </button>
                    <button type="button" id="profile-edit-cancel"
                        class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition cursor-pointer">
                        Отмена
                    </button>
                </div>
            </form>
        </div>

        <div style="padding: 28px;" class="bg-white rounded-2xl border border-slate-200">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Безопасность и пароль</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Регулярно обновляйте пароль для защиты аккаунта.</p>
                </div>
                <button type="button" id="profile-password-toggle"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer shrink-0">
                    Изменить пароль
                </button>
            </div>

            <form id="profile-password-form" method="POST" action="{{ route('password.update') }}"
                style="margin-top: 20px; padding-top: 20px;" class="hidden border-t border-slate-100 space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium text-slate-600 mb-1">Текущий пароль</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                    <p id="err-current_password" class="hidden text-[11px] text-red-500 mt-1"></p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Новый пароль</label>
                        <input type="password" id="password" name="password" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                        <p id="err-password" class="hidden text-[11px] text-red-500 mt-1"></p>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-600 mb-1">Подтвердите пароль</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3 focus:ring-sky-500 focus:border-sky-500">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold rounded-xl transition cursor-pointer">
                        Обновить пароль
                    </button>
                    <button type="button" id="profile-password-cancel"
                        class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition cursor-pointer">
                        Отмена
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}" data-page-script="1"></script>
@endpush