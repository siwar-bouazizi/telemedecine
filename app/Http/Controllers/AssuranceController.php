<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AssuranceController extends Controller
{
    public function getAssurance(){
        $assurance=User::all()->where('role','assurance');//select $ from  assurances
        return view('liste-assurance',['data'=>$assurance]);
    }
     public function deleteAssurance($id){
     $assurance=User::find($id);//select * from assurances where id(base)=url
    //dd($assurance);
    $assurance->delete();
    return redirect('liste-assurance')->with('message','assurance a été bien effacé');
     }
  public function getAssuranceId($id){
    $assurance=User::find($id);
    return view('modifier-assurance',['data'=>$assurance]);
  }

     
     public function ajoutAssurance(Request $req){
        $assurance=new User();
        $assurance->name=$req->name;
        $assurance->numero_police=$req->numero_police;
        $assurance->taux_remboursement=$req->taux_remboursement;
        $assurance->plafond_annuel=$req->plafond_annuel;
          $assurance->email = $req->email;
            $assurance->password = Hash::make($req->password);
        $assurance->save();
        return redirect('/liste-assurance')->with('message','assurance a été bien ajouté');

     }
    public function UpdateAssurance(Request $req){
        //assurance=new User();
        $assurance=User::find($req->id);
        $assurance->name=$req->name;
        $assurance->numero_police=$req->numero_police;
        $assurance->taux_remboursement=$req->taux_remboursement;
        $assurance->plafond_annuel=$req->plafond_annuel;
          $assurance->email = $req->email;
            $assurance->password = Hash::make($req->password);
        $assurance->save();
        return redirect ('/liste-assurance')->with('message','assurance a été bien modifiée');
    }





}
