<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Urlaubsantrag;
use Illuminate\Http\Request;

class UrlaubsantragController extends Controller
{
    // Zeigt alle Urlaubsanträge an, sortiert nach dem Erstellungsdatum (neueste zuerst)
    public function index()
    {
        $antraege = Urlaubsantrag::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.urlaubsantraege.index', compact('antraege'));
    }

     // Genehmigt einen Urlaubsantrag mit der angegebenen ID
    public function genehmigen($id)
    {
        $antrag = Urlaubsantrag::findOrFail($id);
        $antrag->status = 'genehmigt';
        $antrag->save();

        // Zurück zur vorherigen Seite mit Erfolgsmeldung
        return back()->with('success', 'Urlaubsantrag genehmigt.');
    }

    // Lehnt einen Urlaubsantrag mit der angegebenen ID ab
    public function ablehnen($id)
    {
        $antrag = Urlaubsantrag::findOrFail($id);
        $antrag->status = 'abgelehnt';
        $antrag->save();

        // Zurück zur vorherigen Seite mit Erfolgsmeldung
        return back()->with('success', 'Urlaubsantrag abgelehnt.');
    }
}