<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <!-- PROFILE HEADER CARD -->
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
        <div class="bg-white shadow-sm rounded-xl p-6 flex items-center justify-between">

            <!-- LEFT: USER INFO -->
            <div class="flex items-center gap-4">

                <!-- AVATAR -->
                <img
                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=22c55e&color=fff"
                    class="w-14 h-14 rounded-full"
                >

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ auth()->user()->name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

            </div>

            <!-- RIGHT: BADGES -->
            <div class="text-right space-y-1">

                <!-- ROLE BADGE -->
                <div>
                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">
                        {{ auth()->user()->getRoleLabel() }}
                    </span>
                </div>

                <!-- BRANCH -->
                <p class="text-sm text-gray-500">
                    {{ auth()->user()->branch->name ?? 'No Branch Assigned' }}
                </p>

            </div>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- UPDATE PROFILE -->
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="text-sm font-semibold text-gray-600 mb-4">
                    Update Profile Information
                </h3>

                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- UPDATE PASSWORD -->
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="text-sm font-semibold text-gray-600 mb-4">
                    Change Password
                </h3>

                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>

</x-app-layout>