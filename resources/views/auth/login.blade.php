<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">С возвращением</h2>
        <p class="text-sm text-slate-500 mt-1">Войдите, чтобы управлять записями и здоровьем.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-emerald-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com" class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Введите пароль" class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                <span class="ms-2 text-xs text-slate-600">Запомнить меня</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-sky-600 hover:underline">
                    Забыли пароль?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm rounded-lg transition">
                Войти
            </button>
        </div>

        <div class="text-center text-xs text-slate-500 pt-2">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:underline ml-1">Зарегистрироваться</a>
        </div>
    </form>
        <div class="mt-6 pt-5 border-t border-slate-100">
        <p class="text-center text-xs text-slate-400 mb-3">Или войти через сервисы</p>
        <div class="grid grid-cols-3 gap-2">
            <a href="{{ route('social.redirect', 'yandex') }}" class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-red-600 font-bold mr-1.5">Я</span> Яндекс
            </a>
            <a href="{{ route('social.redirect', 'vk') }}" class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-sky-600 font-bold mr-1.5">VK</span> ВКонтакте
            </a>
            <a href="{{ route('social.redirect', 'mailru') }}" class="flex items-center justify-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                <span class="text-blue-600 font-bold mr-1.5">@</span> Mail.ru
            </a>
        </div>
    </div>
</x-guest-layout>
