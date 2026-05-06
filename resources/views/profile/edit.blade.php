<x-app-layout>
    <x-slot name="header">
        <div
            class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Profil') }}
                </h2>

                <!-- Breadcrumb unter der Überschrift -->
                <nav class="mt-1 text-sm text-gray-600" aria-label="Breadcrumb">
                    <ol class="list-reset flex items-center space-x-2">
                        <li>
                            <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Start</a>
                        </li>
                        <li><span class="mx-2">/</span></li>
                        <li>
                            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                        </li>
                        <li><span class="mx-2">/</span></li>
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                        </li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-gray-800" aria-current="page">
                            Profil
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- <a href="{{ route('dashboard') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 whitespace-nowrap">
                ← Dashboard
            </a> -->
        </div>

        {{-- Erfolgsmeldung für Profil- oder Passwort-Update --}}
        @if(session('status') === 'profile-updated')
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="mt-2 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            {{ __('Profil erfolgreich aktualisiert.') }}
        </div>
        @elseif(session('status') === 'password-updated')
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="mt-2 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            {{ __('Passwort erfolgreich aktualisiert.') }}
        </div>
        @endif
    </x-slot>



    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.export-times-form')
                </div>
            </div>


            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>