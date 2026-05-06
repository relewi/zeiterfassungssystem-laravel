@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Urlaub beantragen</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('urlaub.store') }}">
        @csrf

        <div class="form-group">
            <label for="start_datum">Startdatum</label>
            <input type="date" name="start_datum" id="start_datum" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="end_datum">Enddatum</label>
            <input type="date" name="end_datum" id="end_datum" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="kommentar">Kommentar (optional)</label>
            <textarea name="kommentar" id="kommentar" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Urlaub beantragen</button>
    </form>
</div>
@endsection
