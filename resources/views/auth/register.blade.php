<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Забота начинается здесь</h2>
        <p class="text-sm text-slate-500 mt-1">Создайте аккаунт пациента за пару простых шагов.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">ФИО</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Иванов Иван Иванович"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="you@example.com"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="mt-4">
            <x-input-label for="gender" :value="__('Пол')" />
            <select id="gender" name="gender"
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                <option value="">Не указан</option>
                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Мужской</option>
                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Женский</option>
            </select>
            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="Придумайте пароль"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            <p class="mt-1 text-[11px] text-slate-400">Используйте не менее 8 символов.</p>
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Подтверждение
                пароля</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" placeholder="Повторите пароль"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-start pt-1">
            <input id="terms" type="checkbox" required
                class="mt-0.5 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
            <label for="terms" class="ms-2 text-xs text-slate-500">
                Я соглашаюсь с Условиями обслуживания и Политикой конфиденциальности.
            </label>
        </div>

        <div class="pt-2">
            <button type="submit"
                class="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm rounded-lg transition">
                Создать аккаунт
            </button>
        </div>

        <div class="text-center text-xs text-slate-500 pt-2">
            Уже зарегистрированы?
            <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:underline ml-1">Войти</a>
        </div>
    </form>
    <div class="mt-6 pt-5 border-t border-slate-100">
        <p class="text-center text-xs text-slate-400 mb-3">Или войти через сервисы</p>
        <div class="grid grid-cols-3 gap-2">
            <a href="{{ route('social.redirect', 'yandex') }}"
                class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-red-600 font-bold mr-1.5">Я</span> Яндекс
            </a>
            <a href="{{ route('social.redirect', 'vk') }}"
                class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-sky-600 font-bold mr-1.5">VK</span> ВКонтакте
            </a>
            <a href="{{ route('social.redirect', 'mailru') }}"
                class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-blue-600 font-bold mr-1.5">@</span> Mail.ru
            </a>
        </div>
    </div>
</x-guest-layout>