<x-app-layout>
    <x-slot name="header">
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <!-- Linke Seite: Titel und Rolleninfo -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                        {{ __('Dashboard') }}
                    </h2>

                    <!-- Breadcrumb -->
                    <nav class="mt-1 text-sm text-gray-600" aria-label="Breadcrumb">
                        <ol class="list-reset flex items-center space-x-2">
                            <li>
                                <a href="{{ url('/') }}" class="text-blue-600 hover:underline">Start</a>
                            </li>
                            <li><span class="mx-2">/</span></li>
                            <li>
                                <a href="{{ url('/login') }}" class="text-blue-600 hover:underline">Login</a>
                            </li>
                            <li><span class="mx-2">/</span></li>
                            <li class="text-gray-800">
                                Dashboard
                            </li>
                        </ol>
                    </nav>



                    @if (auth()->user()->is_admin)
                    <div class="mt-2">
                        <span class="text-sm font-semibold text-green-600 uppercase tracking-wide">Admin</span>
                        <span class="text-sm text-gray-700 font-medium">| {{ $user->vorname }}
                            {{ $user->nachname }}</span>
                        <a href="{{ route('admin.dashboard') }}" class="ml-4 text-blue-600 hover:underline font-medium">
                            Admin-Bereich
                        </a>
                    </div>
                    @else
                    <div class="mt-2">
                        <span class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Benutzer</span>
                        <span class="text-sm text-gray-700 font-medium">| {{ $user->vorname }}
                            {{ $user->nachname }}</span>
                    </div>
                    @endif
                </div>

                <!-- Profilbild + Dropdown -->
                @auth
                <div x-data="{ open: false }" class="relative">
                    @php
                    $vornameInitial = strtoupper(mb_substr(Auth::user()->vorname ?? '', 0, 1));
                    $nachnameInitial = strtoupper(mb_substr(Auth::user()->nachname ?? '', 0, 1));
                    $initials = $vornameInitial . $nachnameInitial;
                    @endphp


                    <button @click="open = !open"
                        class="flex items-center justify-center h-8 w-8 rounded-full bg-white-600 text-black font-bold text-sm focus:outline-none focus:ring-2 focus:ring-white-400 transition">
                        {{ $initials }}
                    </button>



                    <!-- Dropdown Inhalt -->
                    <div x-show="open" @click.away="open = false" @keydown.escape.window="open = false"
                        class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                        x-cloak>
                        <div class="py-1">
                            <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                {{ Auth::user()->vorname }} {{ Auth::user()->nachname }}
                            </div>

                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                👤 Profil
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    🚪 Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </x-slot>





    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg sm:rounded-lg p-6">

                {{-- Aktionen --}}
                <div class="mb-6 flex flex-wrap gap-4">
                    <form action="{{ route('zeit.start') }}" method="POST">
                        @csrf
                        <x-button color="green">Einstempeln</x-button>
                    </form>

                    <form action="{{ route('pause.start') }}" method="POST">
                        @csrf
                        <x-button color="yellow">Pause starten</x-button>
                    </form>

                    <form action="{{ route('pause.stop') }}" method="POST">
                        @csrf
                        <x-button color="yellow">Pause beenden</x-button>
                    </form>

                    <form action="{{ route('zeit.stop') }}" method="POST">
                        @csrf
                        <x-button color='red'>Ausstempel</x-button>
                    </form>

                    <a href="{{ route('urlaub.meine') }}">
                        <x-button color="blue">Meine Anträge</x-button>
                    </a>


                    {{-- Kalender-Icon Button --}}
                    <button id="calendar-button" type="button"
                        class="border border-gray-300 rounded-md p-2 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300 "
                        title="Datum auswählen" aria-label="Datum auswählen">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </button>

                    {{-- Verstecktes Input-Feld für Flatpickr --}}
                    <input type="text" id="datepicker" name="search" class="flatpickr-input" readonly="readonly"
                        aria-hidden="true"
                        style="position: absolute; width: 1px; height: 1px; padding: 0; border: none; clip: rect(0,0,0,0); overflow: hidden; white-space: nowrap;">




                    {{-- Flatpickr CSS --}}
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />

                    {{-- Flatpickr JS --}}
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/de.js"></script>

                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const calendarBtn = document.getElementById('calendar-button');
                        const datepickerInput = document.getElementById('datepicker');

                        const fp = flatpickr("#datepicker", {
                            dateFormat: "d.m.Y",
                            locale: "de",
                            mode: "range",
                            clickOpens: false,
                            allowInput: false,
                            rangeSeparator: " bis ",
                            onClose: function(selectedDates, dateStr) {
                                if (selectedDates.length === 2) {
                                    window.location.href = '{{ route("dashboard") }}?search=' +
                                        encodeURIComponent(dateStr);
                                }
                            }
                        });


                        calendarBtn.addEventListener('click', () => {
                            fp.open();
                        });
                    });
                    </script>

                </div>



                {{-- Statusanzeige --}}
                <div class="mb-6 p-4 rounded bg-gray-100 border border-gray-300">
                    @if ($status === 'im_dienst')
                    <span class="text-green-600 font-semibold">🟢 Im Dienst.</span>
                    @elseif ($status === 'pause')
                    <span class="text-yellow-600 font-semibold">🟡 Du befindest dich in einer Pause.</span>
                    @else
                    <span class="text-gray-500 font-semibold">⚪ Du bist aktuell nicht eingestempelt.</span>
                    @endif
                </div>

                {{--  --}}
                @once
                @php
                if (!function_exists('formatMinutes')) {
                function formatMinutes($minutes) {
                $minutes = max(0, round($minutes));
                $hours = floor($minutes / 60);
                $mins = $minutes % 60;
                if ($hours && $mins) return "{$hours}h {$mins}min";
                if ($hours) return "{$hours}h";
                return "{$mins}min";
                }
                }
                @endphp
                @endonce

                {{-- Übersicht --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($zeiten as $datum => $eintraege)
                            @php
                            $gesamtArbeitsDauer = $eintraege->sum(function($z) {
                            return ($z->ende && $z->start) ? (strtotime($z->ende) - strtotime($z->start)) / 60 : 0;
                            });

                            $gesamtPause = $eintraege->flatMap->pausen->sum(function($p) {
                            return ($p->ende && $p->start) ? (strtotime($p->ende) - strtotime($p->start)) / 60 : 0;
                            });

                            $ersteStart = optional($eintraege->sortBy('start')->first()->start)->format('H:i') ?? '-';
                            $letztesEnde = $eintraege
                            ->filter(fn($z) => $z->ende) // Nur Einträge mit einem Ende
                            ->sortByDesc(fn($z) => $z->ende) // Nach Ende absteigend sortieren
                            ->first()?->ende?->format('H:i') ?? '-';
                            @endphp

                            {{-- Kopfzeile pro Tag --}}
                            <tr class="bg-gray-50 hover:bg-gray-100 cursor-pointer"
                                onclick="toggleDetails('{{ $datum }}')">
                                <td colspan="5" class="px-6 py-4">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                                        <div>
                                            <div class="text-lg font-bold">
                                                📅 {{ (new \DateTime($datum))->format('d.m.Y') }}
                                            </div>
                                            <div class="text-sm text-gray-600 space-x-4 mt-1">
                                                <span>🎬 Erste Einstempel: <strong>{{ $ersteStart }} Uhr</strong></span>
                                                <span>🏁 Letzte Ausstempel: <strong>{{ $letztesEnde }}
                                                        Uhr</strong></span>
                                                <span>⌛ Arbeitszeit:
                                                    <strong>{{ formatMinutes($gesamtArbeitsDauer) }}</strong></span>
                                                <span>💤 Pausen:
                                                    <strong>{{ $gesamtPause > 0 ? formatMinutes($gesamtPause) : '-' }}</strong></span>
                                            </div>
                                        </div>
                                        <div class="text-xl text-gray-500">
                                            <span id="arrow-{{ $datum }}"></span>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            {{-- Detailansicht --}}
                            <tr id="details-{{ $datum }}" class="hidden">
                                <td colspan="5" class="p-0">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-6 py-2 ">Startzeit</th>
                                                <th class="px-6 py-2">Endzeit</th>
                                                <th class="px-6 py-2">Dauer</th>
                                                <th class="px-6 py-2">Pausen</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($eintraege as $z)
                                            @php
                                            $pauseTotal = $z->pausen->sum(function($p){
                                            return ($p->ende && $p->start) ? (strtotime($p->ende) -
                                            strtotime($p->start)) / 60 : 0;
                                            });
                                            @endphp
                                            <tr class="text-xs hover:bg-gray-50 text-center">
                                                <td class="px-6 py-2">{{ optional($z->start)->format('H:i') ?? '-' }}
                                                </td>
                                                <td class="px-6 py-2">{{ optional($z->ende)->format('H:i') ?? '-' }}
                                                </td>
                                                <td class="px-6 py-2">
                                                    {{ ($z->start && $z->ende) ? formatMinutes((strtotime($z->ende)-strtotime($z->start))/60) : '-' }}
                                                </td>
                                                <td class="px-6 py-2">
                                                    @if ($z->pausen->count())
                                                    <ul class=" list-inside text-xs text-gray-700">
                                                        @foreach ($z->pausen as $pause)
                                                        <li>
                                                            {{ $pause->start ? date('H:i', strtotime($pause->start)) : '?' }}
                                                            -
                                                            {{ $pause->ende ? date('H:i', strtotime($pause->ende)) : '?' }}
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        Gesamt: <strong>{{ formatMinutes($pauseTotal) }}</strong>
                                                    </div>
                                                    @else
                                                    -
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-400 italic">
                                    Keine Zeiteinträge gefunden.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Script zum Ein-/Ausklappen --}}
                <script>
                function toggleDetails(day) {
                    const row = document.getElementById('details-' + day);
                    const arrow = document.getElementById('arrow-' + day);
                    row.classList.toggle('hidden');
                    arrow.textContent = row.classList.contains('hidden') ? '' : '';
                }
                </script>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @endpush




</x-app-layout>