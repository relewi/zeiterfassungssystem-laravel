<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pause;
use App\Models\Zeit;
use DateTime;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;



class ZeitController extends Controller
{

    /**
     * Zeigt alle Zeiteinträge des aktuellen Benutzers
     */
public function index(Request $request)
{
    // Hole User-ID aus Anfrage, fallback auf angemeldeten User
    $userId = $request->query('user_id', Auth::id());

    // Zeiten nur von diesem User, die bearbeitet wurden
    $zeiten = Zeit::with(['pausen', 'kategorie'])
        ->where('user_id', $userId)
        ->whereColumn('updated_at', '<>', 'created_at')
        ->orderBy('start', 'desc')
        ->get();

    return view('zeit.index', compact('zeiten'));
}



    //Formular zum neuen Zeiteintrags
    public function create()
    {
        return view('zeit.create');
    }

    // Speichert einen neuen Zeiteintrag
    public function store(Request $request)
{
    $validated = $request->validate([
        'datum' => 'required|date',
        'startzeit' => 'required|date_format:H:i',
        'endzeit' => 'required|date_format:H:i|after:startzeit',
        'pause_start' => 'nullable|date_format:H:i',
        'pause_ende' => 'nullable|date_format:H:i|after_or_equal:pause_start',
        'kategorie_id' => 'nullable|exists:kategorien,id',
        'user_id' => 'nullable|exists:users,id', // Nur wenn Admin übergeben darf
    ]);

    // Nutzer festlegen: Admin kann für andere speichern
    $user = Auth::user();

    $userId = $user && $user->is_admin && $request->filled('user_id')
    ? $request->input('user_id')
    : $user->id;

    // Berechne Dauer in Minuten
    $start = new DateTime($validated['datum'] . ' ' . $validated['startzeit']);
    $ende = new DateTime($validated['datum'] . ' ' . $validated['endzeit']);
    $diff = $start->diff($ende);
    $dauerInMinuten = ($diff->d * 24 * 60) + ($diff->h * 60) + $diff->i;

    // Zeit speichern
    $zeit = Zeit::create([
        'user_id' => $userId,
        'kategorie_id' => $validated['kategorie_id'] ?? 1,
        'start' => $start->format('Y-m-d H:i:s'),
        'ende' => $ende->format('Y-m-d H:i:s'),
        'dauer' => $dauerInMinuten,
        'datum' => $validated['datum'],
    ]);

    //Pause speichern wenn vorhanden
    if (!empty($validated['pause_start']) && !empty($validated['pause_ende'])) {
        $pauseStart = new DateTime($validated['datum'] . ' ' . $validated['pause_start']);
        $pauseEnde = new DateTime($validated['datum'] . ' ' . $validated['pause_ende']);
        $pauseDauer = ($pauseEnde->getTimestamp() - $pauseStart->getTimestamp()) / 60;

        $zeit->pausen()->create([
            'start' => $pauseStart->format('Y-m-d H:i:s'),
            'ende' => $pauseEnde->format('Y-m-d H:i:s'),
            'dauer' => $pauseDauer,
        ]);
    }

    // Wenn Admin → zurück zur Benutzerseite
    if (Auth::user()->is_admin && $request->filled('user_id')) {
        return redirect()->to("/admin/users/{$userId}")->with('success', 'Zeiteintrag gespeichert!');
    }

    // Normaler User
    return redirect()->route('dashboard')->with('success', 'Zeiteintrag gespeichert!');
}



    // Einstempeln
    public function startZeit(Request $request)
    {
        date_default_timezone_set('Europe/Berlin');

        // Prüfe, ob bereits eine offene Zeiterfassung existiert
        $offen = Zeit::where('user_id', Auth::id())->whereNull('ende')->first();

        if ($offen) {
            return redirect()->back()->with('error', 'Du bist bereits eingestempelt!');
        }

        $request->validate([
            'kategorie_id' => 'nullable|exists:kategorien,id',
        ]);

        // Zeiteintrag starten
        Zeit::create([
            'user_id' => Auth::id(),
            'kategorie_id' => $request->input('kategorie_id', 1),
            'start' => date('Y-m-d H:i:s'),
            'dauer' => 0,
            'datum' => date('Y-m-d'),
        ]);

        return redirect()->back()->with('success', 'Eingestempelt');
    }

    // Ausstempeln
    public function stopZeit()
    {
        date_default_timezone_set('Europe/Berlin');

        $zeit = Zeit::where('user_id', Auth::id())
            ->whereNull('ende')
            ->latest('start')
            ->first();

        if (!$zeit) {
            return redirect()->back()->with('error', 'Keine laufende Zeit gefunden');
        }

        $zeit->ende = date('Y-m-d H:i:s');

        // Dauer in Minuten berechnen
        $start = new DateTime($zeit->start);
        $ende = new DateTime($zeit->ende);
        $dauerInSekunden = $ende->getTimestamp() - $start->getTimestamp();
        $zeit->dauer = (int) round($dauerInSekunden / 60);

        $zeit->save();

        return redirect()->back()->with('success', 'Ausgestempelt. Dauer: ' . $zeit->dauer . ' Minuten.');
    }

    // Pause starten
    public function startPause()
    {
        date_default_timezone_set('Europe/Berlin');

        $zeit = Zeit::where('user_id', Auth::id())->whereNull('ende')->latest('start')->first();

        if (!$zeit) {
            return redirect()->back()->with('error', 'Du hast keine laufende Zeiterfassung.');
        }

        if ($zeit->pausen()->whereNull('ende')->exists()) {
            return redirect()->back()->with('error', 'Es läuft bereits eine Pause.');
        }

        $pause = new Pause([
            'start' => date('Y-m-d H:i:s'),
        ]);

        $zeit->pausen()->save($pause);

        return redirect()->back()->with('success', 'Pause gestartet.');
    }

    // Pause beenden
    public function stopPause()
    {
        date_default_timezone_set('Europe/Berlin');

        $zeit = Zeit::where('user_id', Auth::id())->whereNull('ende')->latest('start')->first();

        if (!$zeit) {
            return redirect()->back()->with('error', 'Du hast keine laufende Zeiterfassung.');
        }

        $pause = $zeit->pausen()->whereNull('ende')->latest('start')->first();

        if (!$pause || !$pause->start) {
            return redirect()->back()->with('error', 'Keine laufende Pause gefunden.');
        }

        $pause->ende = date('Y-m-d H:i:s');

        $start = new DateTime($pause->start);
        $ende = new DateTime($pause->ende);
        $dauerInSekunden = $ende->getTimestamp() - $start->getTimestamp();
        $pause->dauer = (int) round($dauerInSekunden / 60);

        $pause->save();

        return redirect()->back()->with('success', 'Pause beendet. Dauer: ' . $pause->dauer . ' Minuten.');
    }

    // Dashboard mit gruppierten Zeiteinträgen pro Tag
    public function dashboard(Request $request)
{
    //  dd($request->search);
    $query = Zeit::with('pausen')->where('user_id', Auth::id());

    // Falls ein Zeitraum (Range) im search-Parameter mit " bis " übergeben wurde
    $search = $request->search;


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
                $query->whereBetween('datum', [
                    $vonDate->format('Y-m-d'),
                    $bisDate->format('Y-m-d'),
                ]);
            }
        } catch (\Exception $e) {
            // Fehlerbehandlung
        }



    $zeiten = $query->orderBy('start', 'desc')->get()->groupBy(function ($item) {
        return (new DateTime($item->start))->format('Y-m-d');
    });

    return view('dashboard', compact('zeiten'));
}


    // Exportiere Zeiteinträge als CSV
    public function export()
    {
        $userId = Auth::id();

        $zeiten = Zeit::with('pausen')->where('user_id', $userId)->orderBy('start', 'desc')->get();

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=zeiten_export.csv",
        ];

        $callback = function () use ($zeiten) {
            $file = fopen('php://output', 'w');

            // Spaltenüberschriften
            fputcsv($file, ['Datum', 'Startzeit', 'Endzeit', 'Dauer (Min)', 'Pause Start', 'Pause Ende', 'Pause Dauer (Min)']);

            foreach ($zeiten as $zeit) {
                if ($zeit->pausen->count() > 0) {
                    foreach ($zeit->pausen as $pause) {
                        fputcsv($file, [
                            (new DateTime($zeit->start))->format('d.m.Y'),
                            (new DateTime($zeit->start))->format('H:i:s'),
                            $zeit->ende ? (new DateTime($zeit->ende))->format('H:i:s') : '-',
                            $zeit->dauer,
                            $pause->start ? (new DateTime($pause->start))->format('H:i:s') : '-',
                            $pause->ende ? (new DateTime($pause->ende))->format('H:i:s') : '-',
                            $pause->dauer ?? '-',
                        ]);
                    }
                } else {
                    // Falls keine Pause
                    fputcsv($file, [
                        (new DateTime($zeit->start))->format('d.m.Y'),
                        (new DateTime($zeit->start))->format('H:i:s'),
                        $zeit->ende ? (new DateTime($zeit->ende))->format('H:i:s') : '-',
                        $zeit->dauer,
                        '-', '-', '-',
                    ]);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    // Formular zum Bearbeiten Zeiteintrags
    public function edit($id)
    {
        $zeit = Zeit::findOrFail($id);
        return view('zeit.edit', compact('zeit'));
    }

    // Aktualisiere Zeiteintrag mit validierten Daten
    public function update(Request $request, $id)
{
    $zeit = Zeit::findOrFail($id);

    $validated = $request->validate([
        'datum' => 'required|date',
        'startzeit' => 'required|date_format:H:i',
        'endzeit' => 'required|date_format:H:i|after_or_equal:startzeit',
        'kategorie_id' => 'nullable|exists:kategorien,id',
        'pause_start' => 'nullable|date_format:H:i',
        'pause_ende' => 'nullable|date_format:H:i|after_or_equal:pause_start',
    ]);

    // Kombiniere Datum + Zeit für Start und Ende
    $start = new \DateTime($validated['datum'] . ' ' . $validated['startzeit']);
    $ende = new \DateTime($validated['datum'] . ' ' . $validated['endzeit']);

    $zeit->datum = $validated['datum'];
    $zeit->start = $start->format('Y-m-d H:i:s');
    $zeit->ende = $ende->format('Y-m-d H:i:s');

    // Dauer neu berechnen
    $diff = $start->diff($ende);
    $dauerInMinuten = ($diff->d * 24 * 60) + ($diff->h * 60) + $diff->i;
    $zeit->dauer = $dauerInMinuten - $zeit->pausen()->sum('dauer');
    $zeit->kategorie_id = $validated['kategorie_id'] ?? $zeit->kategorie_id;

    $zeit->save();

    // Pausen verarbeiten
    if ($validated['pause_start'] && $validated['pause_ende']) {
        
        $pauseStart = new \DateTime($validated['datum'] . ' ' . $validated['pause_start']);
        $pauseEnde = new \DateTime($validated['datum'] . ' ' . $validated['pause_ende']);
        $pauseDauer = ($pauseEnde->getTimestamp() - $pauseStart->getTimestamp()) / 60;

        // Hole erste Pause oder neu erstellen
        $pause = $zeit->pausen()->first();

        if (!$pause) {
            $pause = new Pause();
            $pause->zeit_id = $zeit->id;
        }

        $pause->start = $pauseStart->format('Y-m-d H:i:s');
        $pause->ende = $pauseEnde->format('Y-m-d H:i:s');
        $pause->dauer = $pauseDauer;
        $pause->save();
    } else {
        // Pause löschen, falls vorhanden
        // $pause = $zeit->pausen()->first();
        // if ($pause) {
        // $pause->delete();
        }
    

    return redirect()->route('zeit.index')->with('success', 'Zeiteintrag aktualisiert!');
    }

    public function destroy($id)
    {
        $zeit = Zeit::findOrFail($id);

        if (!Auth::user()->is_admin && $zeit->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $zeit->delete();

        return redirect()->to("/admin/users/{$zeit->user_id}")->with('success', 'Zeiteintrag wurde gelöscht.');
    }



}
