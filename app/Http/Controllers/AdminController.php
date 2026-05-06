<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Urlaubsantrag;
use App\Models\Zeit;

class AdminController extends Controller
{
    // Admin-Dashboard
   public function index(Request $request)
{
    $query = User::query();

    // Wenn eine Suche eingegeben wurde, filter die Benutzer nach Vorname, Nachname oder Email
    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('vorname', 'like', "%{$search}%")
              ->orWhere('nachname', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $users = $query->get();
    $userIds = $users->pluck('id')->toArray();

    $antraege = Urlaubsantrag::with('user')->whereIn('user_id', $userIds)->get();

    $zeiten = Zeit::with('user')
        ->whereIn('user_id', $userIds)
        ->latest()
        ->get();

    // Zähle offene Urlaubsanträge (Status: offen oder beantragt)
    $neueAntraegeCount = Urlaubsantrag::whereIn('user_id', $userIds)
        ->whereIn('status', ['offen', 'beantragt'])
        ->count();

    return view('admin.dashboard', compact('users', 'antraege', 'zeiten', 'userIds', 'neueAntraegeCount'));
}





    // Alle Benutzer anzeigen
    public function users()
    {
        $users = User::all();

        return view('admin.users.index', compact('users'));
    }

    // Einzelnen Benutzer anzeigen
    public function showUser($id)
{
    $user = User::findOrFail($id);
    $zeiten = Zeit::where('user_id', $user->id)->latest()->get();

    return view('admin.users.show', compact('user', 'zeiten'));
}

    // Admin Rechte umschalten (setzen oder entfernen)
    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);

        // Admin-Status umschalten
        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->back()->with('success', 'Admin-Rechte aktualisiert.');
    }

    // Aktualisiert den Status eines Urlaubsantrags
    public function updateStatus(Request $request, Urlaubsantrag $antrag)
{
    // Validiert den neuen Status (muss offen, genehmigt oder abgelehnt sein)
    $request->validate([
        'status' => 'required|in:offen,genehmigt,abgelehnt',
    ]);

    // Status aktualisieren und speichern
    $antrag->status = $request->input('status');
    $antrag->save();

    return redirect()->back()->with('success', 'Urlaubsantrag wurde aktualisiert.');
}

}