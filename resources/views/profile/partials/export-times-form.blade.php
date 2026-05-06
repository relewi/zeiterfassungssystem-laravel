<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Meine Daten exportieren') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Hier kannst du deine Arbeitszeiten als CSV-Datei exportieren und speichern.') }}
        </p>
    </header>

    <form action="{{ route('profile.export-times') }}" method="GET" class="mt-4">
        <x-button>
            Zeiten exportieren
        </x-button>
    </form>
</section>
