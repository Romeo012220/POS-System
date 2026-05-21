<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="px-6 py-6 bg-gradient-to-b from-white to-gray-50/60 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-lg font-semibold tracking-tight text-gray-900">Welcome back</h1>
                    <p class="text-sm text-gray-600">Sign in to continue to POS.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="px-6 py-6 space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700" />
                <x-text-input
                    id="email"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-red-300 focus:ring-red-500/30"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-700" />

                <x-text-input
                    id="password"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-red-300 focus:ring-red-500/30"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between gap-3">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500/30" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-gray-700 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500/30"
                       href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full justify-center rounded-xl bg-red-600 hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:ring-red-500/40">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

        </form>
    </div>
</x-guest-layout>
