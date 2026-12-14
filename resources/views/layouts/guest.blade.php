<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen grid lg:grid-cols-2">
            <aside class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950 p-12 text-white">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 fill-current text-brand-200" />
                    <span class="text-lg font-extrabold tracking-wide">{{ config('app.name') }}</span>
                </div>

                <div class="max-w-md">
                    <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">Lending, collections and risk in one place.</h1>
                    <p class="mt-4 text-sm md:text-base leading-relaxed text-brand-100">Onboard customers, book and approve loans, reconcile M-Pesa payments and track portfolio health from branch to company level.</p>
                </div>

                <p class="text-xs text-brand-200">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </aside>

            <main class="flex items-center justify-center bg-gray-50 px-6 py-12">
                <div class="w-full max-w-sm">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
