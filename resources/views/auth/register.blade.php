<x-guest-layout :pageTitle="'Register'" :title="'Register'">
    <main class="flex-grow flex items-center justify-center p-6 bg-gray-100 min-h-screen">
        <form method="POST" action="{{ route('register') }}"
            class="bg-white shadow-md rounded px-8 py-6 w-full max-w-md">
            @csrf

            <h2 class="text-2xl font-bold mb-6 text-center text-blue-500">Registrieren</h2>

            <!-- Vorname -->
            <div class="mb-4">
                <x-input-label for="vorname" :value="__('Vorname')" class="block mb-1 text-gray-700" />
                <x-text-input id="vorname" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="text" name="vorname" :value="old('vorname')" required autofocus autocomplete="given-name" />
                <x-input-error :messages="$errors->get('vorname')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Nachname -->
            <div class="mb-4">
                <x-input-label for="nachname" :value="__('Nachname')" class="block mb-1 text-gray-700" />
                <x-text-input id="nachname" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="text" name="nachname" :value="old('nachname')" required autocomplete="family-name" />
                <x-input-error :messages="$errors->get('nachname')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" class="block mb-1 text-gray-700" />
                <x-text-input id="email" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="email" name="email" :value="old('email')" required autocomplete="email" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Passwort -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Passwort')" class="block mb-1 text-gray-700" />
                <x-text-input id="password" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Passwort bestätigen -->
            <div class="mb-4">
                <x-input-label for="password_confirmation" :value="__('Passwort bestätigen')" class="block mb-1 text-gray-700" />
                <x-text-input id="password_confirmation" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-600" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800 underline">
                    {{ __('Bereits registriert?') }}
                </a>

                <button type="submit"
                    class="ml-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    {{ __('Registrieren') }}
                </button>
            </div>
        </form>
    </main>
</x-guest-layout>
