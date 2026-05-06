<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Zeiten von {{ $user->vorname }} {{ $user->nachname }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">Zeiterfassungen</h3>

            @if ($zeiten->isEmpty())
            <p class="text-gray-500">Keine Zeiteinträge vorhanden.</p>
            @else
            <table class="w-full text-left border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Datum</th>
                        <th class="p-2">Start</th>
                        <th class="p-2">Ende</th>
                        <th class="p-2">Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($zeiten as $zeit)
                    <tr class="border-t">
                        <td class="p-2">{{ date('d.m.Y', strtotime($zeit->start)) }}</td>
                        <td class="p-2">{{ date('H:i', strtotime($zeit->start)) }}</td>
                        <td class="p-2">{{ $zeit->ende ? date('H:i', strtotime($zeit->ende)) : 'offen' }}</td>
                        <td class="p-2 space-x-2">
                            <a href="{{ route('zeit.edit', $zeit->id) }}"
                                class="text-blue-600 hover:underline">Bearbeiten</a>

                            <form action="{{ route('zeit.destroy', $zeit->id) }}" method="POST" class="inline-block"
                                onsubmit="return confirm('Eintrag wirklich löschen?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Löschen</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            @endif
        </div>
    </div>
</x-app-layout>