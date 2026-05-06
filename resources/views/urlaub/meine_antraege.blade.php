<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                {{ __('Meine Urlaubsanträge') }}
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
                    <li class="text-gray-800">
                        Meine Urlaubsanträge
                    </li>
                </ol>
            </nav>
        </div>
    </x-slot>


    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded p-6">

                {{-- Button zum neuen Antrag --}}
                <div class="mb-6 flex justify-between items-center">
                    <!-- <a href="{{ route('dashboard') }}">
                        <x-button color="">← Dashboard</x-button>
                    </a> -->

                    <a href="{{ route('urlaub.create') }}">
                        <x-button color="green">➕ Neuer Urlaubsantrag</x-button>
                    </a>
                </div>


                @if($antraege->isEmpty())
                <p class="text-gray-500">Du hast noch keine Urlaubsanträge gestellt.</p>
                @else
                <table class="w-full text-left table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-sm">
                            <th class="px-4 py-2 border">Startdatum</th>
                            <th class="px-4 py-2 border">Enddatum</th>
                            <th class="px-4 py-2 border">Kommentar</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Erstellt am</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antraege as $antrag)
                        <tr class="hover:bg-gray-50 text-sm">
                            <td class="px-4 py-2 border">{{ date('d.m.Y', strtotime($antrag->start_datum)) }}</td>
                            <td class="px-4 py-2 border">{{ date('d.m.Y', strtotime($antrag->end_datum)) }}</td>
                            <td class="px-4 py-2 border">{{ $antrag->kommentar ?? '-' }}</td>
                            <td class="px-4 py-2 border">
                                @if($antrag->status === 'genehmigt')
                                <span class="text-green-600 font-semibold">Genehmigt</span>
                                @elseif($antrag->status === 'abgelehnt')
                                <span class="text-red-600 font-semibold">Abgelehnt</span>
                                @else
                                <span class="text-yellow-600 font-semibold">Offen</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 border">{{ date('d.m.Y H:i', strtotime($antrag->created_at)) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>