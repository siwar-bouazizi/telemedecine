<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DossierMedical;
use App\Models\RendezVous;
use App\Models\Prescription;
use App\Models\Assurance;
use App\Models\Diagnostic;
use App\Models\Activity;
use App\Models\Notification;
use App\Models\Contact;

class DashController extends Controller
{
    public function getdash()
    {
        // Compteurs
        $admin = User::where('role', 'admin')->count();
        $patient = User::where('role', 'patient')->count();
        $medecin = User::where('role', 'medecin')->count();
        $diagnostic = Diagnostic::count();

        // Données récentes
        $medecinData = User::where('role', 'medecin')->latest('id')->first();
        $patientData = User::where('role', 'patient')->whereNotNull('groupe_sanguin')->latest('id')->first();

        $assuranceData = Assurance::latest('id')->first();
        $dossierData = DossierMedical::latest('id')->first();
        $rendezvousData = RendezVous::latest('id')->first();
        $prescriptionData = Prescription::latest('id')->first();

        $activities = Activity::latest()->take(5)->get();

        // Notifications
         
             $allNotifications = Notification::latest()->get();
                $messageNotifications = Notification::latest()->get();
                $alertNotifications = Notification::latest()->get();
        return view('dash', [
            'countadmin' => $admin,
            'countpatient' => $patient,
            'countmedecin' => $medecin,
            'countdiagnostic' => $diagnostic,

            'medecinData' => $medecinData,
            'patientData' => $patientData,
            'assuranceData' => $assuranceData,
            'dossierData' => $dossierData,
            'rendezvousData' => $rendezvousData,
            'prescriptionData' => $prescriptionData,
            'activities' => $activities,

            'allNotifications' => $allNotifications,
            'messageNotifications' => $messageNotifications,
            'alertNotifications' => $alertNotifications,
        ]);
    }
}