<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | МедКеа</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex items-center justify-center p-6">
    <div style="max-width: 460px; width: 100%;"
        class="bg-white rounded-2xl border border-slate-200 shadow-lg p-8 text-center page-animate-in">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-sky-50 text-sky-600 font-extrabold text-2xl mb-5">
            @yield('code')
        </div>

        <h1 class="text-xl font-bold text-slate-900">@yield('title')</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">@yield('message')</p>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-3">
            <button type="button" onclick="window.history.back()"
                class="px-4 py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                ← Назад
            </button>
            <a href="{{ auth()->check() ? route('dashboard') : url('/') }}"
                class="px-4 py-2.5 text-xs font-semibold text-white bg-sky-600 hover:bg-sky-700 rounded-xl transition">
                {{ auth()->check() ? 'В личный кабинет' : 'На главную' }}
            </a>
        </div>
    </div>
</body>

</html>
