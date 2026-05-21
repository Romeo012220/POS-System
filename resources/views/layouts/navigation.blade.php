@php
    function navItemBaseClass()
    {
        return 'group flex items-center gap-3 px-4 py-3 rounded-xl transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40 text-[13px] font-medium leading-5';
    }

    function navIconClass($routeName)
    {
        return request()->routeIs($routeName)
            ? 'text-red-700'
            : 'text-gray-400 group-hover:text-gray-700';
    }

    function navClass($routeName)
    {
        return request()->routeIs($routeName)
            ? 'bg-red-50 text-red-800 font-semibold border border-red-100'
            : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900';
    }
@endphp

<aside class="w-72 bg-white h-screen fixed top-0 left-0 border-r shadow-sm font-sans antialiased text-sm text-gray-800 overflow-hidden">

    <!-- HEADER -->
    <div class="p-5 border-b bg-gradient-to-b from-white to-gray-50/40">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
                </svg>
            </div>
            <div class="leading-tight">
                <h1 class="text-[15px] font-semibold tracking-tight text-gray-900">Delish POS</h1>
                <p class="text-[11px] text-gray-500">Point of Sale</p>
            </div>
        </div>
    </div>

    <!-- DASHBOARD -->
    <div class="p-4">
        <a href="{{ route('home') }}"
           class="{{ navItemBaseClass() }} {{ navClass('home') }}">
            <svg class="h-5 w-5 shrink-0 {{ navIconClass('home') }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9v8a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8z" />
            </svg>
            <span class="truncate">Dashboard</span>
        </a>
    </div>

    <!-- NAV -->
    <nav class="px-4 pb-6 space-y-5">

      @if(auth()->user()->isCashier() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())

<div>
    <p class="px-2 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">
        Transaction
    </p>

    <div class="space-y-1">
        <a href="{{ route('transactions.sales') }}"
           class="{{ navItemBaseClass() }} {{ navClass('transactions.sales') }}">

            <svg class="h-5 w-5 shrink-0 {{ navIconClass('transactions.sales') }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 7h10M7 11h10M7 15h6M6 3h12a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2z" />
            </svg>

            <span class="truncate">Sales Transaction</span>
        </a>
    </div>
</div>

@endif


        <!-- INVENTORY -->
        @if(!auth()->user()->isCashier())

<div>
    <p class="px-2 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">
        Inventory
    </p>

    <div class="space-y-1">

        <a href="{{ route('inventory.menu') }}"
           class="{{ navItemBaseClass() }} {{ navClass('inventory.menu') }}">
            Menu Items
        </a>

        <a href="{{ route('inventory.ingredients') }}"
           class="{{ navItemBaseClass() }} {{ navClass('inventory.ingredients') }}">
            Ingredients
        </a>

    </div>
</div>

@endif

      <!-- USER MANAGEMENT -->
@if(auth()->user()->role === 'super_admin')

<div x-data="{ open: true }">

    <!-- HEADER (CLICKABLE) -->
    <button @click="open = !open"
        class="w-full flex items-center justify-between px-4 py-3 rounded-xl hover:bg-gray-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">

        <span class="flex items-center gap-3 text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            User Management
        </span>

        <!-- ARROW -->
        <svg class="w-4 h-4 transform transition"
             :class="{ 'rotate-180': open }"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7" />
        </svg>

    </button>

    <!-- DROPDOWN CONTENT -->
    <div x-show="open"
         x-transition
         class="mt-1 space-y-1 pl-4">

        <a href="{{ route('users.index') }}"
           class="{{ navItemBaseClass() }} {{ navClass('users.index') }}">
            <svg class="h-5 w-5 shrink-0 {{ navIconClass('users.index') }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
            </svg>
            <span class="truncate">Users</span>
        </a>

        <a href="{{ route('branches.index') }}"
           class="{{ navItemBaseClass() }} {{ navClass('branches.index') }}">
            <svg class="h-5 w-5 shrink-0 {{ navIconClass('branches.index') }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9v6a3 3 0 1 0 3 3h6a3 3 0 1 0 3-3V9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6z" />
            </svg>
            <span class="truncate">Branches</span>
        </a>

    </div>

</div>

@endif

    </nav>

</aside>