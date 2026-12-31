<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Task Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        <x-navigation />
        <div class="min-w-0 flex-1">
            <header class="border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                <div class="mx-auto max-w-7xl text-sm font-semibold text-slate-700">
                Task Management System
                </div>
            </header>
            <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-8 sm:py-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>