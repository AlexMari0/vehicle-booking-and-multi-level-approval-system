<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Premium background gradient and subtle industrial grid pattern -->
        <div class="min-h-screen relative flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-slate-50 via-indigo-50/50 to-slate-100 overflow-hidden">
            
            <!-- Soft gradient ambient glow bubbles -->
            <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-indigo-200/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-40 -right-40 w-96 h-96 rounded-full bg-blue-200/20 blur-3xl pointer-events-none"></div>
            
            <!-- Tech/fleet telemetry dot grid overlay -->
            <div class="absolute inset-0 z-0 opacity-[0.06] pointer-events-none" style="background-image: radial-gradient(#1b5fb3 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
            
            <!-- Spaced Logo element -->
            <div class="z-10 mb-8 transform hover:scale-[1.02] transition duration-300">
                <a href="/">
                    <x-application-logo class="w-80 h-auto text-gray-500" />
                </a>
            </div>

            <!-- Glassmorphic form card with increased breathing space -->
            <div class="w-full sm:max-w-md z-10 px-8 py-7 bg-white/90 backdrop-blur-md border border-slate-200/50 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
