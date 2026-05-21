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
    <body class="font-sans text-gray-900 antialiased bg-gray-100">
        <div class="p-6 sm:p-8 lg:p-10">
            <div class="mx-auto w-full max-w-5xl overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <!-- LEFT BRAND PANEL -->
                    <div class="hidden lg:flex relative overflow-hidden min-h-[520px]">
                        <div class="absolute inset-0 bg-gradient-to-br from-red-700 via-red-600 to-red-500"></div>
                        <div class="absolute inset-0 opacity-20"
                             style="background-image: radial-gradient(circle at 20% 10%, rgba(255,255,255,0.35), transparent 45%), radial-gradient(circle at 80% 70%, rgba(255,255,255,0.25), transparent 50%);">
                        </div>

                        <div class="relative z-10 p-12 flex flex-col justify-between w-full">
                            <div>
                                <p class="text-white/80 text-sm font-semibold tracking-wider uppercase">POS</p>
                                <h1 class="mt-3 text-4xl font-semibold tracking-tight text-white">
                                    Fast, simple, and reliable point of sale.
                                </h1>
                                <p class="mt-4 text-white/80 text-base leading-relaxed max-w-lg">
                                    Manage sales, inventory, branches, and users in one place with a clean and modern dashboard.
                                </p>
                            </div>

                            <div class="text-white/70 text-sm">
                                © {{ date('Y') }}  POS System
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT FORM PANEL -->
                    <div class="flex items-center justify-center px-6 py-10 lg:p-12">
                        <div class="w-full max-w-md">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
