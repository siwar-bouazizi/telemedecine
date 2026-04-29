<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class MedecinController extends Controller
{
     public function getMedecin(){
        $medecins = User::all()->where('role','medecin'); // select * from medecins

        return view('liste-medecin', ['data' => $medecins]);
    }
      
    public function deleteMedecin($id){
        $medecin=User::find($id);//select *froms medecins where id(base)=url
        //dd($medecins);
        $medecin->delete();
        return redirect('/liste-medecin')->with('message','Medecin a été bien effacé');
    }
    public function getMedecinId($id){
        $medecin=User::find($id);
        return view('modifier-medecin',['data'=>$medecin]);
    }
   
public function ajoutMedecin(Request $req){
        $medecin =new User();
        $medecin->name=$req->name;
        $medecin->numero_ordre=$req->numero_ordre;
        $medecin->biographie=$req->biographie;
        $medecin->disponibilite=$req->disponibilite;
        $medecin->tarif_consultation=$req->tarif_consultation;  
        $medecin->experience_annee = $req->experience_annee;
        $medecin->note_moyenne=$req->note_moyenne;
        $medecin->email = $req->email;
      $medecin->password = Hash::make($req->password);
     $medecin->save();
     return redirect('/liste-medecin')->with('message','medecin a été bien ajouté');
    } 
    public function UpdateMedecin(Request $req){
        //$medecin=new User();
        $medecin=User::find($req->id);
        $medecin->name=$req->name;
        $medecin->numero_ordre=$req->numero_ordre;
        $medecin->biographie=$req->biographie;
        $medecin->disponibilite=$req->disponibilite;
        $medecin->tarif_consultation=$req->tarif_consultation;
        $medecin->experience_annee=$req->experience_annee;
        $medecin->note_moyenne=$req->note_moyenne;
        $medecin->email = $req->email;
        $medecin->password = Hash::make($req->password);
        $medecin->save();
        return redirect('liste-medecin')->with('message','medecin a été bien modifié');

    }
    

}