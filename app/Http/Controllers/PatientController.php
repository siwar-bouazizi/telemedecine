<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Activity;

class PatientController extends Controller
{
    public function getPatient(){
        $patients=User::all()->where('role','patient');//select * from patients
        return view('liste-patient',['data'=>$patients]);
        }
        public function deletePatient ($id){
            $patient=User::find($id);//select * from patient where id(base)=url
            //dd(patient);
            $patient->delete();
            return redirect('/liste-patient')->with('message','patient a été bien effacé');

        }
       public function getPatientId($id){
        $patient=User::find($id);
        return view('modifier-patient',['data'=>$patient]);
       }
    
        public function ajoutPatient(Request $req){
            $patient=new User;
            $patient->name=$req->name;
            $patient->date_naissance=$req->date_naissance;
            $patient->adresse=$req->adresse;
            $patient->sexe=$req->sexe;
            $patient->groupe_sanguin=$req->groupe_sanguin;
            $patient->poids=$req->poids;
            $patient->taille=$req->taille;
            $patient->contact_urgence=$req->contact_urgence;
            $patient->numero_securite_sociale=$req->numero_securite_sociale;
            $patient->email = $req->email;
            $patient->password = Hash::make($req->password);
             $patient->save();

    Activity::create([
        'titre' => 'Nouveau patient ajouté',
        'description' => $patient->name . ' a été ajouté à la plateforme.',
        'type' => 'patient',
    ]);

            return redirect('/liste-patient')->with('message','patient a été bien ajouté');


        }
        public function UpdatePatient(Request $req){
            //$patient=new User();
            $patient=User::find($req->id);
            $patient->name=$req->name;
            $patient->date_naissance=$req->date_naissance;
            $patient->adresse=$req->adresse;
            $patient->sexe=$req->sexe;
            $patient->groupe_sanguin=$req->groupe_sanguin;
            $patient->poids=$req->poids;
            $patient->taille=$req->taille;
            $patient->contact_urgence=$req->contact_urgence;
             $patient->numero_securite_sociale=$req->numero_securite_sociale;
             $patient->email = $req->email;
             $patient->password = Hash::make($req->password);
             $patient->save();
             return redirect('/liste-patient')->with('message','patient a été bien modifiée');
         
    
        }
           public function index(Request $request)
{
    $search = $request->search;

        if($search){
            $patients = User::where('role', 'patient')
            ->where('name', 'like', '%' . $search . '%')->get();
                        
    } else {
           $patients = User::where('role', 'patient')->get();
       }

    return view('liste-patient', ['data' => $patients]);
}


  }

