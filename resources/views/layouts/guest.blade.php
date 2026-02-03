<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Citas Barber</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-slate-950 text-slate-100">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.22),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(16,185,129,0.18),_transparent_45%)]"></div>
            <div class="relative min-h-screen flex flex-col sm:justify-center items-center px-4 py-10">
                <div class="flex items-center gap-3 text-slate-100">
                    <a href="/" class="flex items-center gap-3">
                        <x-application-logo class="w-12 h-12 fill-current text-slate-100" />
                        <span class="text-lg font-semibold tracking-wide">{{ config('app.name', 'Sistema de Citas') }}</span>
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-8 px-6 py-6 bg-white/95 text-slate-900 shadow-xl shadow-black/20 overflow-hidden sm:rounded-2xl border border-white/50">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
