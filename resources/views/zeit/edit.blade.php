<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Zeiteintrag bearbeiten
            </h2>

            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Admin Bereich
            </a>
        </div>
    </x-slot>



    <div class="py-6 max-w-lg mx-auto">
        <form method="POST" action="{{ route('zeit.update', $zeit->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="datum" class="block font-medium text-gray-700">Datum</label>
                <input type="date" name="datum" id="datum" value="{{ old('datum', $zeit->datum) }}"
                    class="border rounded px-3 py-2 w-full" required>
            </div>

            <div class="mb-4">
                <label for="startzeit" class="block font-medium text-gray-700">Startzeit</label>
                <input type="time" name="startzeit" id="startzeit"
                    value="{{ old('startzeit', date('H:i', strtotime($zeit->start))) }}"
                    class="border rounded px-3 py-2 w-full" required>
            </div>

            <div class="mb-4">
                <label for="endzeit" class="block font-medium text-gray-700">Endzeit</label>
                <input type="time" name="endzeit" id="endzeit"
                    value="{{ old('endzeit', $zeit->ende ? date('H:i', strtotime($zeit->ende)) : '') }}"
                    class="border rounded px-3 py-2 w-full" required>
            </div>

            {{-- Pause Start --}}
            @php
            $pause = $zeit->pausen->first();
            @endphp

            <div class="mb-4">
                <label for="pause_start" class="block font-medium text-gray-700">Pause Start</label>
                <input type="time" name="pause_start" id="pause_start"
                    value="{{ old('pause_start', $pause ? date('H:i', strtotime($pause->start)) : '') }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            {{-- Pause Ende --}}
            <div class="mb-4">
                <label for="pause_ende" class="block font-medium text-gray-700">Pause Ende</label>
                <input type="time" name="pause_ende" id="pause_ende"
                    value="{{ old('pause_ende', $pause ? date('H:i', strtotime($pause->ende)) : '') }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div class="mb-4">
                <label for="kategorie_id" class="block font-medium text-gray-700">Kategorie</label>
                <select name="kategorie_id" id="kategorie_id" class="border rounded px-3 py-2 w-full">
                    <option value="1" {{ $zeit->kategorie_id == 1 ? 'selected' : '' }}>Projekt 1</option>
                    <option value="2" {{ $zeit->kategorie_id == 2 ? 'selected' : '' }}>Projekt 2</option>
                    <option value="3" {{ $zeit->kategorie_id == 3 ? 'selected' : '' }}>Home Office</option>
                </select>
            </div>

            <div class="flex items-center gap-4">
                <x-button color="green" type="submit">
                    Speichern
                </x-button>

                <a href="{{ route('admin.dashboard') }}">
                    <x-button color="yellow" type="button">
                        Abbrechen
                    </x-button>
                </a>

            </div>

        </form>
    </div>
</x-app-layout>