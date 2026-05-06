<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Urlaubsanträge verwalten</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto space-y-4">
        @foreach ($antraege as $antrag)
        <div class="border rounded p-4 shadow-sm">
            <div class="flex justify-between">
                <div>
                    <strong>{{ $antrag->user->vorname }} {{ $antrag->user->nachname }}</strong><br>
                    <span class="text-gray-600">{{ $antrag->start_datum->format('d.m.Y') }} - {{ $antrag->end_datum->format('d.m.Y') }}</span><br>
                    <p>{{ $antrag->kommentar }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    @if ($antrag->status === 'ausstehend')
                    <form method="POST" action="{{ route('admin.urlaubsantraege.genehmigen', $antrag->id) }}">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Genehmigen</button>
                    </form>
                    <form method="POST" action="{{ route('admin.urlaubsantraege.ablehnen', $antrag->id
