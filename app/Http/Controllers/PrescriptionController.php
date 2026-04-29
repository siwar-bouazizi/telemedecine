<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Activity;

class PrescriptionController extends Controller
{
public function create()
{
    $medecins = User::where('role', 'medecin')->get();

    return view('front.prescription', compact('medecins'));
}

public function store(Request $req)
{
    $req->validate([
        'type_maladie' => 'required|string|max:255',
        'medecin_id' => 'required',
        'description' => 'nullable|string',
    ]);

    $prescription = auth()->user(); 
    $prescription->role = 'prescription';
    $prescription->name = auth()->check() ? auth()->user()->name : 'Patient';
    $prescription->email = auth()->check() ? auth()->user()->email : 'patient@test.com';
    $prescription->password = Hash::make('12345678');

    $prescription->type_maladie = $req->type_maladie;
    $prescription->medecin_id = $req->medecin_id;
    $prescription->description = $req->description;

    $prescription->save();

    Activity::create([
        'titre' => 'Demande prescription',
        'description' => 'Une nouvelle demande de prescription a été envoyée par un patient.',
        'type' => 'prescription',
    ]);

    return back()->with('message', 'Demande envoyée avec succès');
}

    public function getPrescription(){
        $prescription=User::all()->where('role','prescription');
        return view('liste-prescription',['data'=>$prescription]);
    }
    public function deletePrescription($id){
        $prescription = User::find($id);
        //dd($prescription);
        $prescription->delete();
        return redirect('/liste-prescription')->with('message','prescription a été bien éffacée');
    }
    public function getPrescriptionId($id){
        $prescription=User::find($id);
        return view('modifier-prescription',['data'=>$prescription]);
    }


    public function ajoutPrescription(Request $req){
        $prescription=new User();
          $prescription->role = 'prescription';
       $prescription->medicaments=$req->medicaments;
       $prescription->dossage=$req->dossage;
       $prescription->duree_traitement=$req->duree_traitement;
       $prescription->instructions=$req->instructions;
       $prescription->date=$req->date;
       $prescription->email=$req->email;
        $prescription->password = Hash::make($req->password);
        $prescription->name = $req->name;
       $prescription->save();

       Activity::create([
    'titre' => 'Prescription envoyée',
    'description' => 'Une nouvelle prescription a été enregistrée.',
    'type' => 'prescription',
]);
       return redirect('/liste-prescription')->with('message','prescription a été bien ajoutée');

    }
    public function UpdatePrescription(Request $req){
        //prescription=new User();
        $prescription=User::find($req->id);
        $prescription->medicaments=$req->medicaments;
        $prescription->dossage=$req->dossage;
        $prescription->duree_traitement=$req->duree_traitement;
        $prescription->instructions=$req->instructions;
        $prescription->date=$req->date;
        $prescription->email=$req->email;
        $prescription->password = Hash::make($req->password);
        $prescription->name = $req->name;
        $prescription->save();
        return redirect('/liste-prescription')->with('message','prescription a été bien modifiée');
    }
}
