<?php

namespace App\Http\Controllers;
use App\Models\Zeit;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DateTime;
use Illuminate\Support\Facades\Auth;
use App\Models\Urlaubsantrag;

class DashboardController extends Controller
{
    // Zeigt das Dashboard für den eingeloggten Benutzer an
    public function index(Request $request)
{
    $user = Auth::user();

    // Such-Input holen (z.B. 03.09.2025)
    $search = $request->input('search');

    $zeitenQuery = Zeit::where('user_id', $user->id)->with('pausen');

    if ($search) {
    // Unterstützt: "01.10.2025 bis 05.10.2025", "01.10.2025 to 05.10.2025" oder einzelne Tage
    if (str_contains($search, ' bis ')) {
        [$von, $bis] = explode(' bis ', $search);
    } elseif (str_contains($search, ' to ')) {
        [$von, $bis] = explode(' to ', $search);
    } elseif (str_contains($search, ',')) {
        [$von, $bis] = explode(',', $search);
    } else {
        $von = $bis = $search;
    }

    try {
        $vonDate = DateTime::createFromFormat('d.m.Y', trim($von));
        $bisDate = DateTime::createFromFormat('d.m.Y', trim($bis));

        if ($vonDate && $bisDate) {
            $zeitenQuery->whereBetween('datum', [
                $vonDate->format('Y-m-d'),
                $bisDate->format('Y-m-d'),
            ]);
        } elseif ($vonDate) {
            // Nur ein Tag
            $zeitenQuery->whereDate('datum', $vonDate->format('Y-m-d'));
        }
    } catch (\Exception $e) {
        // Fehler ignorieren oder loggen
    }
}


    // Zeiten abrufen und gruppieren
    $zeiten = $zeitenQuery->orderBy('start', 'desc')->get()->groupBy(function ($zeit) {
        return $zeit->start ? (new DateTime($zeit->start))->format("d.m.Y") : 'Unbekannt';
    });

    // Laufende Zeit prüfen
    $laufendeZeit = Zeit::where('user_id', $user->id)
        ->whereNull('ende')
        ->latest('start')
        ->first();

    $status = 'offline';
    if ($laufendeZeit) {
        if ($laufendeZeit->pausen()->whereNull('ende')->exists()) {
            $status = 'pause';
        } else {
            $status = 'im_dienst';
        }
    }

    // Urlaubsanträge laden (falls benötigt)
    $urlaubsantraege = Urlaubsantrag::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    // Alle Variablen an die View übergeben
    return view('dashboard', compact('zeiten', 'user', 'status', 'urlaubsantraege'));
}




    



    
}
