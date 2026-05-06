<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Zeigt alle Benutzer in der Übersicht an
    public function index()
    {
        // Alle Benutzer aus Datenbank laden
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Speichert die Änderungen an einem Benutzer
    public function update(Request $request, User $user)
    {
        $request->validate([
            'vorname' => 'required|string|max:255',
            'nachname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'boolean',
        ]);

        // Aktualisiert den Benutzer mit den neuen Daten
        $user->update($request->only('vorname', 'nachname', 'email', 'is_admin'));

        // Leitet zurück zur Benutzerliste mit Erfolgsmeldung
        return redirect()->route('admin.users.index')->with('success', 'Benutzer wurde aktualisiert.');
    }

    // Ändert den Admin-Status eines Benutzers (an/aus)
    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Admin-Status wurde geändert.');
    }

    // Löscht einen Benutzer
    public function destroy(User $user)
{
    $user->delete();
    // Zurück zur Benutzerliste mit Erfolgsmeldung
    return redirect()->route('admin.users.index')->with('success', 'Benutzer wurde gelöscht.');
}

// Zeigt die Arbeitszeiten eines Benutzers an
public function zeiten(User $user)
{
    // Holt die Arbeitszeiten des Benutzers, sortiert nach neuestem Datum
    $zeiten = $user->zeiten()->latest()->get();

    // Zeigt die Ansicht mit Benutzer und seinen Zeiten an
    return view('admin.users.zeiten', compact('user', 'zeiten'));
}



}
