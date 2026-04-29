<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class SpecialiteController extends Controller
{
    public function getSpecialite(){
        $specialite = User::all()->where('role','specialite'); //select * from specialites
        return view('liste-specialite',['data'=>$specialite]);
    }
public function deleteSpecialite($id){
    $specialite=User::find($id);//select * from specialites 
    //dd(specialite);
    $specialite->delete();
    return redirect('/liste-specialite')->with('message','specialite a été bien éffacé');
}
public function getSpecialiteId($id){
    $specialite=User::find($id);
    return view('modifier-specialite',['data'=>$specialite]);
}

public function ajoutSpecialite(Request $req){
    $sepcialite=new User();
    $sepcialite->name=$req->name;
    $sepcialite->description=$req->description;
    $sepcialite->email=$req->email;
     $sepcialite->password = Hash::make($req->password);
    $sepcialite->save();
    return redirect('/liste-specialite')->with('message','sepcialite a été bien ajoutée');
} 
   public function UpdateSpecialite(Request $req){
    //$specialite= new User();
    $specialite= User::find($req->id);
    $specialite->name=$req->name;
    $specialite->description=$req->description;
    $specialite->email=$req->email;
     $specialite->password = Hash::make($req->password);
    $specialite->save();
    return redirect('/liste-specialite')->with('message','specialite a été bien modifiée');

   }



}
