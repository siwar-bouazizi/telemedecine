<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;  

class AdminController extends Controller
{
    public function getAdmin(){
        $admins = User::all()->where('role','admin'); // select * from admins

        return view('liste-admin', ['data' => $admins]);
    }
 
public  function deleteAdmin($id){
    $admin=User::find($id); //select*from admins where id(base)=url
    //dd($admin);
    $admin->delete();
    return redirect('/liste-admin')->with('message','admin a été bien effacé');
}

public function getAdminId($id){
    $admin= User::find($id);
    return view('/modifier-admin',['data'=>$admin]);
}


public function ajoutAdmin(Request $req){
    $admin=new User;
    $admin->name=$req->name;
    $admin->email=$req->email;
   $admin->password = Hash::make($req->password);
    $admin->role = "admin";
    $admin->save();
    return redirect('/liste-admin')->with('message','admin a été bien ajouté');
}
public function UpdateAdmin(Request $req){
    //$admin=new User;
    $admin = User::find($req->id);
    $admin->name=$req->name;
    $admin->email=$req->email;
    $admin->password = Hash::make($req->password);
    $admin->save();
    return redirect('/liste-admin')->with('message','admin a été bien modifié');
}
public function dashboard()
{
    $nbContacts = \App\Models\Contact::where('lire', 0)->count();
    $contactsNonLus = \App\Models\Contact::where('lire', 0)->latest()->get();

    return view('admin.dashboard', compact('nbContacts', 'contactsNonLus'));
}





}



