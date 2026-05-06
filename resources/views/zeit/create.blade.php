<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Neuer Zeiteintrag
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('zeit.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="datum" class="block text-sm font-medium text-gray-700">Datum</label>
                <input type="date" name="datum" id="datum" required class="mt-1 block w-full rounded border-gray-300 shadow-sm" />
            </div>

            <div>
                <label for="startzeit" class="block text-sm font-medium text-gray-700">Startzeit</label>
                <input type="time" name="startzeit" id="startzeit" required class="mt-1 block w-full rounded border-gray-300 shadow-sm" />
            </div>

            <div>
                <label for="endzeit" class="block text-sm font-medium text-gray-700">Endzeit</label>
                <input type="time" name="endzeit" id="endzeit" required class="mt-1 block w-full rounded border-gray-300 shadow-sm" />
            </div>

            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">Speichern</button>
            </div>
        </form>
    </div>
</x-app-layout>
