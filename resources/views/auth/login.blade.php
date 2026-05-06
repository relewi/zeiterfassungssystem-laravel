

<x-guest-layout :pageTitle="'Login'" :title="'Login'">

<x-slot name="header">
        <x-breadcrumb title="Login" />
    </x-slot>
    

<main class="flex-grow flex items-center justify-center p-6 bg-gray-100 min-h-screen">
        <form method="POST" action="{{ route('login') }}"
    class="bg-white shadow-md rounded px-8 py-6 w-full max-w-full sm:max-w-md md:max-w-lg">
    @csrf
          
    

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />


        <h2 class="text-2xl font-bold mb-6 text-center text-blue-500">Anmelden</h2>

        <!-- Email -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" class="block mb-1 text-gray-700" />
            <x-text-input id="email" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
        </div>

        <!-- Passwort -->
        <div class="mb-4">
            <x-input-label for="password" :value="__('Passwort')" class="block mb-1 text-gray-700" />
            <x-text-input id="password" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
        </div>

        <!-- Angemeldet bleiben -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center text-gray-700">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                    name="remember" />
                <span class="ml-2 text-sm">{{ __('Angemeldet bleiben') }}</span>
            </label>

            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800 underline text-center">
                {{ __('Passwort vergessen?') }}
            </a>
            @endif
        </div>

        <!-- Buttons -->
        <div class="flex flex-col space-y-4 mt-4">
            <button type="submit"
                class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                {{ __('Anmelden') }}
            </button>

            <a href="{{ route('register') }}"
                class="w-full text-center px-4 py-2 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-100">
                Neues Konto erstellen
            </a>
        </div>
    </form>
</main>
</x-guest-layout>
