<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Delish POS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-100">

<!-- TOP BAR -->
<header class="bg-white shadow-sm border-b px-6 py-3 flex items-center justify-between font-sans antialiased">

    <!-- LEFT -->
    <div class="text-sm text-gray-500">
        Delish POS System
    </div>

    <!-- RIGHT USER PROFILE -->
    <div x-data="{ open: false }" class="relative">

        <button type="button"
            class="flex items-center gap-3 rounded-2xl px-2 py-1.5 hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-haspopup="menu"
        >

            <!-- AVATAR -->
            <img
                src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ef4444&color=fff"
                class="w-9 h-9 rounded-full ring-1 ring-gray-200"
            >

            <!-- INFO -->
            <div class="text-right leading-tight">
                <p class="text-sm font-semibold text-gray-900">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ auth()->user()->getRoleLabel() ?? auth()->user()->role }}
                </p>
            
            </div>

            <!-- ARROW -->
            <svg class="w-4 h-4 text-gray-400 transition" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>

        </button>

        <!-- DROPDOWN -->
        <div x-show="open"
             x-transition
             @click.outside="open = false"
             class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden z-50"
             role="menu"
             style="display: none;"
        >

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-2 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition"
               role="menuitem">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-gray-100 text-gray-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                    </svg>
                </span>
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-4 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 transition"
                    role="menuitem">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 17l5-5-5-5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12H9" />
                        </svg>
                    </span>
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-72 shrink-0">
        @include('layouts.navigation')
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 min-w-0 p-6">

        {{ $slot }}

    </div>

</div>

@livewireScripts

</body>
</html>