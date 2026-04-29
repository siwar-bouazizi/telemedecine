<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Activity;
class RendezVousController extends Controller
{
    public function getRendezvous(){
        $rendezvous=User::all()->where('role','rendezvous'); //select *from rendezvous
        return view('liste-rendez-vous',['data'=>$rendezvous]);
    }
  public function deleteRendezvous($id){
    $rendezvous=User::find($id);//select $ from rendezvous where id(base)=url
    //dd($rendezvous);
    $rendezvous->delete();
    return redirect ('/liste-rendez-vous')->with('message','rendezvous a été bien éffacé');
  }
   public function getRendezvousId($id){
  $rendezvous=User::find($id);
  return view('modifier-rendez-vous',['data'=>$rendezvous]);

   }
  public function ajoutRendezvous(Request $req){
    $rendezvous=new User();
    $rendezvous->date=$req->date;
    $rendezvous->heure=$req->heure;
    $rendezvous->statut=$req->statut;
    $rendezvous->motif=$req->motif;
    $rendezvous->type_consultation=$req->type_consultation;
    $rendezvous->lien_visio=$req->lien_visio;
    $rendezvous->remarques=$req->remarques;
    $rendezvous->email=$req->email;
    $rendezvous->name = $req->name;
     $rendezvous->password = Hash::make($req->password);
    $rendezvous->save();
         Activity::create([
    'titre' => 'Rendez-vous confirmé',
    'description' => 'Un nouveau rendez-vous a été ajouté.',
    'type' => 'rendezvous',
]);
    return redirect('/liste-rendez-vous')->with('message','rendezvous a été bien ajoutée');
  } 
  public function UpdateRendezvous(Request $req){
    //rendezvous=new User();
  $rendezvous= User::find($req->id);
  $rendezvous->date=$req->date;
  $rendezvous->heure=$req->heure;
  $rendezvous->statut=$req->statut;
  $rendezvous->motif=$req->motif;
  $rendezvous->type_consultation=$req->type_consultation;
  $rendezvous->lien_visio=$req->lien_visio;
  $rendezvous->remarques=$req->remarques;
  $rendezvous->email=$req->email;
  $rendezvous->name = $req->name;
   $rendezvous->password = Hash::make($req->password);
  $rendezvous->save();
  return redirect('/liste-rendez-vous')->with('message','rendezvous a été bien modifiée');

  }



}
