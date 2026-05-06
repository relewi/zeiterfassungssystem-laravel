<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Urlaubsantrag;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NeuerUrlaubsantrag;

class UrlaubsantragController extends Controller
{
    /**
     * Zeigt das Formular zum Erstellen eines neuen Urlaubsantrags.
     */
    public function create()
    {
        return view('urlaub.create');
    }

    /**
     * Speichert einen neuen Urlaubsantrag.
     */
    public function store(Request $request)
    {
    $request->validate([
    'start_datum' => 'required|date',
    'end_datum' => 'required|date|after_or_equal:start_datum',
    'kommentar' => 'nullable|string',
    ]);

    // Erstelle einen neuen Urlaubsantrag mit den eingegebenen Daten
    $antrag = Urlaubsantrag::create([
        'user_id' => Auth::id(),
        'start_datum' => $request->start_datum,
        'end_datum' => $request->end_datum,
        'kommentar' => $request->kommentar,
        'status' => 'beantragt',
    ]);

     // Benachrichtige alle Admins über den neuen Antrag
    $admins = User::where('is_admin', true)->get();
    foreach ($admins as $admin) {
        $admin->notify(new NeuerUrlaubsantrag($antrag));
    }

        return redirect()->route('dashboard')->with('success', 'Urlaubsantrag eingereicht.');
    }

    /**
     * Zeigt alle Urlaubsanträge (für Admins oder Manager).
     */
    public function index() // für Admin/Manager
    {
        // Lade alle Anträge inklusive Benutzerdaten (für Übersicht)
        $antraege = Urlaubsantrag::with('user')->orderBy('created_at', 'desc')->get();
        return view('urlaub.admin_index', compact('antraege'));
    }

    /**
     * Aktualisiert den Status eines Urlaubsantrags (z. B. genehmigt oder abgelehnt).
     */
    public function updateStatus(Request $request, Urlaubsantrag $antrag)
    {
        // Validiert den neuen Status
        $request->validate([
            'status' => 'required|in:genehmigt,abgelehnt',
        ]);

        // Speichert den neuen Status
        $antrag->status = $request->status;
        $antrag->save();

        return redirect()->back()->with('success', 'Status aktualisiert.');
    }

    /**
     * Zeigt die eigenen Urlaubsanträge des eingeloggten Benutzers.
     */
    public function meineAntraege()
{
    // Aktueller Benutzer
    $user = Auth::user();

    // Lade alle Anträge des Benutzers, neueste zuerst
    $antraege = Urlaubsantrag::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('urlaub.meine_antraege', compact('antraege'));
}


}
