<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Urlaub beantragen') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded p-6">

                @if ($errors->any())
                <div class="mb-4">
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('urlaub.store') }}">
                    @csrf

                    {{-- Startdatum --}}
                    <div class="mb-4">
                        <label for="start_datum" class="block text-sm font-medium text-gray-700">Startdatum</label>
                        <input type="date" id="start_datum" name="start_datum" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>

                    {{-- Enddatum --}}
                    <div class="mb-4">
                        <label for="end_datum" class="block text-sm font-medium text-gray-700">Enddatum</label>
                        <input type="date" id="end_datum" name="end_datum" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>

                    {{-- Kommentar --}}
                    <div class="mb-4">
                        <label for="kommentar" class="block text-sm font-medium text-gray-700">Kommentar
                            (optional)</label>
                        <textarea id="kommentar" name="kommentar" rows="3"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
                    </div>

                    {{-- Absenden --}}
                    <div class="mt-6">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">
                            Absenden
                        </button>
                        <a href="{{ route('urlaub.meine') }}"
                            class="ml-4 px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400 inline-block text-center">
                            Zurück
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>