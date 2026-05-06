<x-app-layout>
    <x-slot name="header">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        
        
        <div>
            <!-- Titel -->
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Dashboard
            </h2>

            <!-- Breadcrumb -->
            <nav class="mt-1 text-sm text-gray-600" aria-label="Breadcrumb">
                <ol class="list-reset flex items-center space-x-2">
                    <li>
                        <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Start</a>
                    </li>
                    <li><span class="mx-2">/</span></li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                    </li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-800">
                        Admin
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Rechte Seite: Zurück-Button -->
        <!-- <div>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Dashboard
            </a>
        </div> -->

    </div>
</x-slot>


    

    

    {{-- Benutzerübersicht --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-12 mb-12">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">👥 Benutzerliste</h2>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6 flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Benutzer oder Urlaubsanträge suchen..."
                    class="border rounded px-3 py-2 flex-grow" />
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Suchen
                </button>
            </form>

            <table class="w-full text-left border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Name</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>
                            <a href="{{ route('admin.users.show', $user->id) }}"
                                class="text-blue-600 hover:underline">
                                {{ $user->vorname }} {{ $user->nachname }}
                            </a>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->is_admin ? '✅ Ja' : '⛔ Nein' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    {{-- Benachrichtigung für neue Urlaubsanträge --}}
    @if ($neueAntraegeCount > 0)
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-12">
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded" role="alert">
            <strong>⚠️ Neue Urlaubsanträge:</strong>  {{ $neueAntraegeCount }} offene Anträge warten auf Prüfung.
            <a href="#urlaubsantraege" class="underline ml-2">Zur Übersicht</a>
        </div>
    </div>
    @endif

    {{-- Urlaubsanträge Übersicht --}}
    <div id="urlaubsantraege" class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-12">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">📄 Urlaubsanträge</h2>

            @php
            $userIds = $users->pluck('id')->toArray();
            $gefilterteAntraege = $antraege->filter(fn($a) => in_array($a->user_id, $userIds));
            @endphp

            @if ($gefilterteAntraege->isEmpty())
                <p class="text-gray-500">Es gibt noch keine Urlaubsanträge.</p>
            @else
            <table class="w-full text-left border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Mitarbeiter</th>
                        <th class="p-2">Von</th>
                        <th class="p-2">Bis</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Kommentar</th>
                        <th class="p-2">Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gefilterteAntraege as $antrag)
                    <tr class="border-t">
                        <td class="p-2">{{ $antrag->user->vorname }} {{ $antrag->user->nachname }}</td>
                        <td class="p-2">{{ date('d.m.Y', strtotime($antrag->start_datum)) }}</td>
                        <td class="p-2">{{ date('d.m.Y', strtotime($antrag->end_datum)) }}</td>
                        <td class="p-2">{{ ucfirst($antrag->status) }}</td>
                        <td class="p-2">{{ $antrag->kommentar ?? '-' }}</td>
                        <td class="p-2">
                            @if ($antrag->status === 'beantragt' || $antrag->status === 'offen')
                            <div class="flex gap-2">
                                <form action="{{ route('urlaub.updateStatus', $antrag) }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="status" value="genehmigt">
                                    <button type="submit"
                                        class="w-full px-4 py-2 bg-green-600 text-black rounded hover:bg-green-700">
                                        Genehmigen
                                    </button>
                                </form>
                                <form action="{{ route('urlaub.updateStatus', $antrag) }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="status" value="abgelehnt">
                                    <button type="submit"
                                        class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                        Ablehnen
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-gray-500 italic">Schon {{ ucfirst($antrag->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
    

    {{-- Zeiterfassungen Übersicht (nur heute & gefiltert) --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-12">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">⏱️ Zeiterfassungen (Heute)</h2>

            @php
            $userIds = $users->pluck('id')->toArray();
            $heute = (new DateTimeImmutable())->format('Y-m-d');

            $gefilterteZeiten = $zeiten->filter(function ($zeit) use ($userIds, $heute) {
                $startDatum = (new DateTime($zeit->start))->format('Y-m-d');
                return in_array($zeit->user_id, $userIds) && $startDatum === $heute;
            });
            @endphp

            @if ($gefilterteZeiten->isEmpty())
                <p class="text-gray-500">Keine Zeiteinträge für heute.</p>
            @else
            <table class="w-full text-left border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Benutzer</th>
                        <th class="p-2">Datum</th>
                        <th class="p-2">Start</th>
                        <th class="p-2">Ende</th>
                        <th class="p-2">Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gefilterteZeiten as $zeit)
                    @php
                        $start = new DateTime($zeit->start);
                        $end = $zeit->ende ? new DateTime($zeit->ende) : null;
                    @endphp
                    <tr class="border-t">
                        <td class="p-2">{{ $zeit->user->vorname }} {{ $zeit->user->nachname }}</td>
                        <td class="p-2">{{ $start->format('d.m.Y') }}</td>
                        <td class="p-2">{{ $start->format('H:i') }}</td>
                        <td class="p-2">{{ $end ? $end->format('H:i') : 'Noch aktiv' }}</td>
                        <td class="p-2 space-x-2">
                            <a href="{{ route('zeit.edit', $zeit->id) }}" class="text-blue-600 hover:underline">Bearbeiten</a>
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
