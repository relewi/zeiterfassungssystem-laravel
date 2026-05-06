<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Passwort aktualisieren') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Stelle sicher, dass dein Konto ein langes, sicheres Passwort verwendet.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" :value="__('Aktuelles Passwort')" />
            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Neues Passwort')" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Neues Passwort bestätigen')" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-button>{{ __('Speichern') }}</x-button>
        </div>
    </form>

    {{-- Erfolgsmeldung --}}
    @if (session('status') === 'password-updated')
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
        class="fixed bottom-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg text-sm font-semibold"
        role="alert">
        {{ __('Passwort erfolgreich aktualisiert.') }}
    </div>
    @endif
</section>