<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Benutzer bearbeiten</h2>
    </x-slot>

    <div class="py-6 max-w-lg mx-auto">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="vorname" class="block font-medium text-gray-700">Vorname</label>
                <input type="text" name="vorname" id="vorname" value="{{ old('vorname', $user->vorname) }}" class="border rounded px-3 py-2 w-full" required>
            </div>

            <div class="mb-4">
                <label for="nachname" class="block font-medium text-gray-700">Nachname</label>
                <input type="text" name="nachname" id="nachname" value="{{ old('nachname', $user->nachname) }}" class="border rounded px-3 py-2 w-full" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block font-medium text-gray-700">E-Mail</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="border rounded px-3 py-2 w-full" required>
            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" name="is_admin" id="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }} class="mr-2">
                <label for="is_admin" class="text-gray-700">Admin-Rechte</label>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">Speichern</button>
                <a href="{{ route('admin.users.index') }}" class="ml-4 text-gray-600 hover:underline">Abbrechen</a>
            </div>
        </form>
    </div>
</x-app-layout>
