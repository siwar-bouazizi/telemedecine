<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class MessageController extends Controller
{
public function getMessage(){
    $message=User::all()->where('role','message');//select * from messages
    return view('liste-message',['data'=>$message]);
}
  public function deleteMessage($id){
    $message=User::find($id);//select * from messages where id(base)=url
    //dd($message);
    $message->delete();
    return redirect('/liste-message')->with('message','message a été bien éffacé');

  }
   public function getMessageId($id){
    $message=User::find($id);
  return view('modifier-message',['data'=>$message]);
   }

 
  public function ajoutMessage(Request $req){
$message=new User();
$message->contenu=$req->contenu;
$message->date_envoi=$req->date_envoi;
$message->lu=$req->lu;
$message->type_message=$req->type_message;
$message->email=$req->email;
 $message->password = Hash::make($req->password);
 $message->name = $req->name;
$message->save();
return redirect('/liste-message')->with('message','message a été bien ajoutée');
  }
   public function UpdateMessage(Request $req){
    //$message=new User();
    $message=User::find($req->id);
    $message->contenu=$req->contenu;
    $message->date_envoi=$req->date_envoi;
    $message->lu=$req->lu;
    $message->type_message=$req->type_message;
    $message->email=$req->email;
    $message->password = Hash::make($req->password);
     $message->name = $req->name;
    $message->save();
    return redirect('/liste-message')->with('message','message a été bien modifiée');
   }
  


  

}
