<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'МедКеа Клиника') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased bg-slate-50">
    <div class="min-h-screen flex flex-col justify-between p-6">
        <div>
            <a href="/" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900">
                ← Назад в клинику
            </a>
        </div>

        <div class="w-full max-w-md mx-auto my-8">
            <div class="flex flex-col items-center mb-6">
                <a href="/" class="flex flex-col items-center">
                    <div class="w-10 h-10 bg-sky-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm">
                        +
                    </div>
                    <span class="mt-3 font-bold text-xl text-slate-900">МедКеа Клиника</span>
                </a>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                Ваши медицинские данные конфиденциальны и надежно защищены.
            </p>
        </div>

        <div class="text-center text-xs text-slate-400">
            © 2026 МедКеа Клиника
        </div>
    </div>
</body>
</html>
