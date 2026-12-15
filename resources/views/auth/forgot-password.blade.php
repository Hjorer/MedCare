<x-guest-layout>
    <div class="mb-4 text-sm text-slate-600">
        Забыли пароль? Укажите ваш email, и мы отправим ссылку для создания нового пароля.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a href="{{ route('login') }}" class="text-xs text-slate-500 hover:text-sky-600 hover:underline">
                ← Вернуться ко входу
            </a>

            <x-primary-button class="bg-sky-600 hover:bg-sky-700">
                Отправить ссылку
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
