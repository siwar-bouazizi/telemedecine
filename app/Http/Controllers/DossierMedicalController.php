<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; 
use App\Models\Activity;
class DossierMedicalController extends Controller
{
    public function getdossiermedicale(){
        $dossiermedicale =User::all()->where('role','dossiermedicale');//select $ from dossiermedicale
        return view('liste-dossier-medicale',['data'=>$dossiermedicale]);
    }
    public function deletedossiermedicale($id){
        $dossiermedicale =User::find($id);
        //dd($dossiermedicale);
        $dossiermedicale->delete();
        return redirect('/liste-dossier-medicale')->with('message','dossier medicale a été bien éffacée');

    }
     public function getDossiermedicaleId($id){
        $dossiermedicale=User::find($id);
        return view('modifier-dossier-medicale',['data'=>$dossiermedicale]);
     }



    public function ajoutDossiermedicale(Request $req){
       $dossiermedicale = new User();
       
        $dossiermedicale->date_creation=$req->date_creation;
        $dossiermedicale->antecedents_medicaux=$req->antecedents_medicaux;
        $dossiermedicale->allergies=$req->allergies;
        $dossiermedicale->historique=$req->historique;
         $dossiermedicale->email=$req->email;
        $dossiermedicale->password = Hash::make($req->password);
           $dossiermedicale->name = $req->name;
        $dossiermedicale->save();

          Activity::create([
    'titre' => 'Dossier médical créé',
    'description' => 'Un nouveau dossier médical a été créé.',
    'type' => 'dossier',
]);
        return redirect('/liste-dossier-medicale')->with('message','dossier medicale a été bien ajoutée');
    }
      public function UpdateDossiermedicale(Request $req){
        //dossiermedicale=new User();
        $dossiermedicale=User::find($req->id);
        $dossiermedicale->date_creation=$req->date_creation;
        $dossiermedicale->antecedents_medicaux=$req->antecedents_medicaux;
        $dossiermedicale->allergies=$req->allergies;
        $dossiermedicale->historique=$req->historique;
        $dossiermedicale->email=$req->email;
           $dossiermedicale->name = $req->name;
        $dossiermedicale->password = Hash::make($req->password);

        $dossiermedicale->save();
        return redirect ('/liste-dossier-medicale')->with('message','dossier medicale a été bien modifiée');
      }
}
