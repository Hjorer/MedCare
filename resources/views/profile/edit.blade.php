@extends('layouts.app')

@section('title', 'Профиль пациента')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Личные данные</h2>
                    <p class="text-xs text-slate-500 mt-1">Информация о вашей учётной записи.</p>
                </div>
                <button type="button" id="profile-edit-toggle"
                    class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer shrink-0">
                    Изменить
                </button>
            </div>

            <dl id="profile-view-block" class="mt-5 divide-y divide-slate-100 text-xs">
                <div class="py-3 flex items-center justify-between gap-4">
                    <dt class="text-slate-500">ФИО</dt>
                    <dd id="profile-view-name" class="font-semibold text-slate-900">{{ auth()->user()->name }}</dd>
                </div>
                <div class="py-3 flex items-center justify-between gap-4">
                    <dt class="text-slate-500">Email</dt>
                    <dd id="profile-view-email" class="font-semibold text-slate-900">{{ auth()->user()->email }}</dd>
                </div>
                <div class="py-3 flex items-center justify-between gap-4">
                    <dt class="text-slate-500">Роль</dt>
                    <dd class="font-semibold text-slate-900 capitalize">{{ auth()->user()->role }}</dd>
                </div>
            </dl>

            <form id="profile-info-form" method="POST" action="{{ route('profile.update') }}" novalidate
                class="hidden mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="profile-name" class="block text-xs font-semibold text-slate-700 mb-1.5">ФИО</label>
                    <input id="profile-name" name="name" type="text"
                        value="{{ old('name', auth()->user()->name) }}"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    <p id="profile-name-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
                </div>

                <div>
                    <label for="profile-email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input id="profile-email" name="email" type="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    <p id="profile-email-error" class="mt-1.5 text-xs text-red-600 hidden"></p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="profile-edit-cancel"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition cursor-pointer">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                        Сохранить
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Пароль</h2>
                    <p class="text-xs text-slate-500 mt-1">Пароль скрыт в целях безопасности.</p>
                </div>
                <button type="button" id="profile-password-toggle"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition cursor-pointer shrink-0">
                    Изменить пароль
                </button>
            </div>

            <form id="profile-password-form" method="POST" action="{{ route('password.update') }}" novalidate
                class="hidden mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Текущий пароль</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    <p id="err-current_password" class="mt-1.5 text-xs text-red-600 hidden"></p>
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Новый пароль</label>
                    <input id="new_password" name="password" type="password" autocomplete="new-password"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    <p id="err-password" class="mt-1.5 text-xs text-red-600 hidden"></p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Повторите пароль</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                        class="w-full rounded-xl border-slate-200 text-xs py-2.5 px-3.5 focus:border-sky-500 focus:ring-sky-500">
                    <p id="err-password_confirmation" class="mt-1.5 text-xs text-red-600 hidden"></p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="profile-password-cancel"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition cursor-pointer">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                        Обновить пароль
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection