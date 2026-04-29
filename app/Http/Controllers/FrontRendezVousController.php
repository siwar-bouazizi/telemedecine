<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\RendezVous;

class FrontRendezVousController extends Controller
{
    public function create($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'patient') {
            return redirect()->route('login');
        }

        $docteur = User::findOrFail($id);

        return view('front.rendez-vous', compact('docteur'));
    }

   public function store(Request $request, $id)
{
    $request->validate([
        'date' => 'required',
        'heure' => 'required',
        'type_consultation' => 'required',
        'motif' => 'required',
    ]);

    RendezVous::create([
        'patient_id' => Auth::id(),
        'medecin_id' => $id,
        'date' => $request->date,
        'heure' => $request->heure,
        'type_consultation' => $request->type_consultation,
        'motif' => $request->motif,
        'lien_visio' => 'https://meet.google.com/test',
        
        'statut' => 'en_attente',
    ]);

    return back()->with('success', 'Rendez-vous ajouté avec succès');
}
}