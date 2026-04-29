<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class DiagonsticController extends Controller
{
    public function getdiagonstic(){
        $diagonstic=User::all()->where('role','diagonstic');//select $ from diagonstics

     return view('/liste-diagonstic',['data'=>$diagonstic]);
    }
    public function deletediagonstic($id){
        $diagonstic=User::find($id);//select * from diagonstic where id(base)=url
        //dd($diagonstic);
        $diagonstic->delete();
        return redirect('/liste-diagonstic')->with('message','diagonstic a été bien éffacé');


    }
      public function getDiagonsticId($id){
        $diagonstic=User::find($id);
        return view('modifier-diagnostic',['data'=>$diagonstic]);
      }


    public function ajoutDiagonstic(Request $req){
        $diagonstic=new User();
        $diagonstic->description=$req->description;
        $diagonstic->date=$req->date;
        $diagonstic->gravite=$req->gravite;
        $diagonstic->docteurId=$req->docteurId;
            $diagonstic->email = $req->email;
            $diagonstic->password = Hash::make($req->password);
             $diagonstic->name = $req->name;
       $diagonstic->save();
       return redirect('/liste-diagonstic')->with('message','diagonstic a été bie, ajoutée');
        }
        public function UpdateDiagonstic(Request $req){
            //$diagonstic=  new User();
            $diagonstic=User::find($req->id);
            $diagonstic->description=$req->description;
            $diagonstic->date=$req->date;
            $diagonstic->gravite=$req->gravite;
            $diagonstic->docteurId=$req->docteurId; 
             $diagonstic->email = $req->email;
            $diagonstic->password = Hash::make($req->password);
             $diagonstic->name = $req->name;
            $diagonstic->save();
            return redirect('/liste-diagonstic')->with('message','diagonstic a été bien modifiée');
        }

}
