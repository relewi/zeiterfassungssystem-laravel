<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use DateTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Zeigt das Profilbearbeitungs-Formular an.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
{
    // Aktuell eingeloggter Benutzer
    $user = Auth::user();

    // Validiert die Eingaben
    $validatedData = $request->validate([
        'vorname' => ['required', 'string', 'max:255'],
        'nachname' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
    ]);

    $user->update($validatedData);

    // Leitet zum Dashboard weiter mit einer Erfolgsmeldung
    return redirect()->route('dashboard')->with('status', 'profile-updated');

}


    /**
     * Aktualisiert das Passwort des Benutzers.
     */
    public function updatePassword(Request $request)
    {
        // Validierung der Eingaben
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = $request->user();

        // Überprüft, ob das aktuelle Passwort korrekt ist
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => __('Das aktuelle Passwort ist falsch.'),
            ]);
        }

        // Setzt neue Passwort
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'password-updated');
    }

    /**
     * Exportiert die Arbeitszeiten des Benutzers als CSV-Datei.
     */
    public function export()
{
    $user = Auth::user();

    // CSV wird gestreamt (direkt zum Download)
    $response = new StreamedResponse(function () use ($user) {
        $handle = fopen('php://output', 'w');

        // Lade Zeiten mit Pausen
        $zeiten = $user->zeiten()->with('pausen')->orderBy('start', 'desc')->get();

        // CSV Header
        fputcsv($handle, ['Datum', 'Startzeit', 'Endzeit', 'Dauer (Min)', 'Pause Start', 'Pause Ende', 'Pause Dauer (Min)'], ';');

        // Gehe jede Zeit durch
        foreach ($zeiten as $zeit) {

            // Wenn Pausen vorhanden sind, zeige jede Pause einzeln
            if ($zeit->pausen->count() > 0) {
                foreach ($zeit->pausen as $pause) {
                    fputcsv($handle, [
                        (new DateTime($zeit->start))->format('d.m.Y'),
                        (new DateTime($zeit->start))->format('H:i:s'),
                        $zeit->ende ? (new DateTime($zeit->ende))->format('H:i:s') : '-',
                        $zeit->dauer,
                        $pause->start ? (new DateTime($pause->start))->format('H:i:s') : '-',
                        $pause->ende ? (new DateTime($pause->ende))->format('H:i:s') : '-',
                        $pause->dauer ?? '-',
                    ], ';');
                }
            } else {
                // Wenn keine Pausen: Zeile ohne Pausendaten
                fputcsv($handle, [
                    (new DateTime($zeit->start))->format('d.m.Y'),
                    (new DateTime($zeit->start))->format('H:i:s'),
                    $zeit->ende ? (new DateTime($zeit->ende))->format('H:i:s') : '-',
                    $zeit->dauer,
                    '-', '-', '-',
                ], ';');
            }
        }

        // CSV schließen
        fclose($handle);
    });

    // Header setzen, damit Browser die Datei als CSV erkennt
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="arbeitszeiten.csv"');

    return $response;
}


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}