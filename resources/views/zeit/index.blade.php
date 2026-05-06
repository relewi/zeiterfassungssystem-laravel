<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Zeiterfassungen
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
        <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
            {{ session('success') }}
            <a href="{{ route('admin.dashboard') }}" class="ml-4 text-blue-600 hover:underline font-medium">
                Zum Admin-Bereich
            </a>
        </div>
        @endif

        <div class="overflow-x-auto bg-white p-6 shadow-sm sm:rounded-lg">
            <table class="min-w-full border text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Datum</th>
                        <th class="border px-4 py-2">Start</th>
                        <th class="border px-4 py-2">Ende</th>
                        <th class="border px-4 py-2">Dauer (Min)</th>
                        <th class="border px-4 py-2">Pause start</th>
                        <th class="border px-4 py-2">Pause ende</th>
                        <th class="border px-4 py-2">Kategorie</th>
                        <th class="border px-4 py-2">Aktion</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($zeiten as $zeit)
                    @php
                    $pause = $zeit->pausen->first();
                    @endphp
                    <tr>
                        <td class="border px-4 py-2">
                            {{ \DateTime::createFromFormat('Y-m-d', $zeit->datum)->format('d.m.Y') }}
                        </td>
                        <td class="border px-4 py-2">{{ date('H:i', strtotime($zeit->start)) }}</td>
                        <td class="border px-4 py-2">
                            {{ $zeit->ende ? date('H:i', strtotime($zeit->ende)) : '-' }}
                        </td>
                        <td class="border px-4 py-2">{{ $zeit->dauer }}</td>

                        {{-- Pause: nur erste Pause anzeigen --}}
                        <td class="border px-4 py-2">{{ $pause?->start ? date('H:i', strtotime($pause->start)) : '-' }}
                        </td>
                        <td class="border px-4 py-2">{{ $pause?->ende ? date('H:i', strtotime($pause->ende)) : '-' }}
                        </td>

                        <td class="border px-4 py-2">{{ $zeit->kategorie->name ?? 'Keine' }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('zeit.edit', $zeit->id) }}"
                                class="text-blue-600 hover:underline">Bearbeiten</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Keine Zeiteinträge vorhanden.</td>
                    </tr>
                    @endforelse


                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>