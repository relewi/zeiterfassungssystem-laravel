<x-app-layout>
    <x-slot name="header">
        <div
            class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Benutzer: {{ $user->vorname }} {{ $user->nachname }}
                </h2>

                <!-- Breadcrumb -->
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
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Admin
                                Bereich</a>
                        </li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-gray-800" aria-current="page">
                            Benutzerprofil
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- <a href="{{ route('admin.dashboard') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 whitespace-nowrap">
                ← Admin Bereich
            </a> -->
        </div>
    </x-slot>


    <div class="py-12 space-y-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        {{-- Benutzerinfo --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4">Benutzerinformationen</h3>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Admin:</strong> {{ $user->is_admin ? '✅ Ja' : '❌ Nein' }}</p>
        </div>

        {{-- Zeiterfassungen --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4"> Zeiterfassungen</h3>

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
                        <td class="p-2">{{ $zeit->ende ? date('H:i', strtotime($zeit->ende)) : 'Noch aktiv' }}</td>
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

                    {{-- Pausen anzeigen --}}
                    @if ($zeit->pausen->count())
                    <tr class="bg-gray-50 text-sm text-gray-700">
                        <td colspan="4" class="p-2">
                            @foreach ($zeit->pausen as $pause)
                            Pause: {{ $pause->start ? date('H:i', strtotime($pause->start)) : '?' }} bis
                            {{ $pause->ende ? date('H:i', strtotime($pause->ende)) : '?' }}<br>
                            @endforeach
                        </td>
                    </tr>
                    @endif
                    @endforeach

                </tbody>
            </table>
            @endif
        </div>

        {{-- Zeiteintrag hinzufügen --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4">Neuer Zeiteintrag</h3>

            <form action="{{ route('zeit.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">

                {{-- Datum, Start, Ende --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">📅 Datum</label>
                        <input type="date" name="datum" class="w-full border px-3 py-2 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">🕒 Startzeit</label>
                        <input type="time" name="startzeit" class="w-full border px-3 py-2 rounded-md shadow-sm"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">🕔 Endzeit</label>
                        <input type="time" name="endzeit" class="w-full border px-3 py-2 rounded-md shadow-sm">
                    </div>
                </div>

                {{-- Pause --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">⏸️ Pausenstart</label>
                        <input type="time" name="pause_start" class="w-full border px-3 py-2 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">▶️ Pausenende</label>
                        <input type="time" name="pause_ende" class="w-full border px-3 py-2 rounded-md shadow-sm">
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-4">
                    <button type="submit"
                        class="bg-blue-600 text-black px-5 py-2 rounded hover:bg-blue-700 transition">Speichern</button>
                </div>
            </form>
        </div>


    </div>
</x-app-layout>