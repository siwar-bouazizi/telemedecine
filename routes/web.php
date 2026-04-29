<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AcompagnieController; // ← orthographe correcte
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AssuranceController;
use App\Http\Controllers\PaimentController;
use App\Http\Controllers\DossierMedicalController;
use App\Http\Controllers\DiagonsticController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ContactController;
 use App\Http\Controllers\HomeController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\GeminiController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\FrontDoctorController;
use App\Http\Controllers\FrontRendezVousController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
}); 
Route::get('/test',function(){
    return view('dash');
});

Route::get('/afficher-message/{id}',[ContactController::class,'getContactId']);



Route::get('/liste-admin',[AdminController::class,'getAdmin'])->middleware('auth');
Route::get('/liste-medecin',[MedecinController::class,'getMedecin']);
Route::get('/liste-patient',[PatientController::class,'getPatient']);
Route::get('/liste-acompagnie',[AcompagnieController::class,'getAcompagnie']);
Route::get('liste-specialite',[SpecialiteController::class,'getSpecialite']);
Route::get('liste-rendez-vous',[RendezvousController::class,'getRendezvous']);
Route::get('liste-message',[MessageController::class,'getMessage']);
Route::get('liste-assurance',[AssuranceController::class,'getAssurance']);
Route::get('liste-paiment',[PaimentController::class,'getPaiment']);
Route::get('liste-dossier-medicale',[DossierMedicalController::class,'getdossiermedicale']);
Route::get('/liste-diagonstic',[DiagonsticController::class,'getdiagonstic']);
Route::get('/liste-prescription',[PrescriptionController::class,'getPrescription']);
Route::get('liste-contact',[ContactController::class,'getContact']);


Route::get('/ajouter-admin', function () {
    return view('ajouter-admin');
})->middleware('auth');

Route::get('/ajouter-medecin',function(){
    return view('ajouter-medecin');
});
Route::get('/ajouter-patient', function () {
    return view('ajouter-patient');
});
Route::get('/ajouter-assurance',function(){
    return view('ajouter-assurance');
});
Route::get('/ajouter-diagonstic',function(){
    return view('ajouter-diagonstic');
});
Route::get('/ajouter-dossier-medicale',function(){
    return view('ajouter-dossier-medicale');
});
Route::get('/ajouter-rendez-vous',function(){
    return view('ajouter-rendez-vous');
});
Route::get('/ajouter-prescription',function(){
    return view('ajouter-prescription');
});
Route::get('/ajouter-specialite',function(){
return view('ajouter-specialite');
});
Route::get('/ajouter-message',function(){
    return view('ajouter-message');
});
Route::get('/ajouter-paiment',function(){
    return view('ajouter-paiment');
});




Route::post('/addAdmin',[AdminController::class,'ajoutAdmin']);
Route::post('/addMedecin',[MedecinController::class,'ajoutMedecin']);
Route::post('/addPatient',[PatientController::class,'ajoutPatient']);
Route::post('/addAssurance',[AssuranceController::class,'ajoutAssurance']);
Route::post('/addDiagonstic',[DiagonsticController::class,'ajoutDiagonstic']);
Route::post('/addDossiermedicale',[DossierMedicalController::class,'ajoutDossiermedicale']);
Route::post('/addRendezvous',[RendezvousController::class,'ajoutRendezvous']);
Route::post('/addPrescription',[PrescriptionController::class,'ajoutPrescription']);
Route::post('/addSpecialite',[SpecialiteController::class,'ajoutSpecialite']);
Route::post('/addMessage',[MessageController::class,'ajoutMessage']);
Route::post('/addPaiment',[PaimentController::class,'ajoutPaiment']);




Route::get('/modifier-admin/{id}',[AdminController::class,'getAdminId'])->middleware('auth');
Route::get('/modifier-medecin/{id}',[MedecinController::class,'getMedecinId']);
Route::get('/modifier-assurance/{id}',[AssuranceController::class,'getAssuranceId']);
Route::get('/modifier-patient/{id}',[PatientController::class,'getPatientId']);
Route::get('/modifier-diagonstic/{id}',[DiagonsticController::class,'getDiagonsticId']);
Route::get('/modifier-dossier-medicale/{id}',[DossierMedicalController::class,'getDossiermedicaleId']);
Route::get('/modifier-message/{id}',[MessageController::class,'getMessageId']);
Route::get('/modifier-paiment/{id}',[PaimentController::class,'getPaimentId']);
Route::get('/modifier-prescription/{id}',[PrescriptionController::class,'getPrescriptionId']);
Route::get('/modifier-rendez-vous/{id}',[RendezvousController::class,'getRendezvousId']);
Route::get('/modifier-specialite/{id}',[SpecialiteController::class,'getSpecialiteId']);


Route::post('/modifAdmin',[AdminController::class,'UpdateAdmin']);
Route::post('/modifMedecin',[MedecinController::class,'UpdateMedecin']);
Route::post('/modifAssurance',[AssuranceController::class,'UpdateAssurance']);
Route::post('/modifPatient',[PatientController::class,'UpdatePatient']);
Route::post('/modifDiagonstic',[DiagonsticController::class,'UpdateDiagonstic']);
Route::post('/modifDossiermedicale',[DossierMedicalController::class,'UpdateDossiermedicale']);
Route::post('/modifMessage',[MessageController::class,'UpdateMessage']);
Route::post('/modifPaiment',[PaimentController::class,'UpdatePaiment']);
Route::post('/modifPrescription',[PrescriptionController::class,'UpdatePrescription']);
Route::post('/modifRendezvous',[RendezvousController::class,'UpdateRendezvous']);
Route::post('/modifSpecialite',[SpecialiteController::class,'UpdateSpecialite']);



Route::get('/suppAdmin/{id}',[Admincontroller::class,'deleteAdmin']);
Route::get('/suppAcompagnie/{id}',[AcompagnieController::class,'deleteAcompagnie']);
Route::get('/suppPatient/{id}',[PatientController::class,'deletePatient']);
Route::get('/suppMedecin/{id}',[MedecinController::class,'deleteMedecin']);
Route::get('/suppAssurance/{id}',[AssuranceController::class,'deleteAssurance']);
Route::get('/suppPaiment/{id}',[PaimentController::class,'deletePaiment']);
Route::get('/suppMessage/{id}',[MessageController::class,'deleteMessage']);
Route::get('/suppRendezvous/{id}',[RendezvousController::class,'deleteRendezvous']);
Route::get('/suppSpecialite/{id}',[SpecialiteController::class,'deleteSpecialite']);
Route::get('/suppdossiermedicale/{id}',[DossierMedicalController::class,'deletedossiermedicale']);
Route::get('/suppdiagonstic/{id}',[DiagonsticController::class,'deletediagonstic']);
Route::get('/suppPrescription/{id}',[PrescriptionController::class,'deletePrescription']);


Auth::routes();

Route::get('/home', [HomeController::class, 'index']);


Route::get('/checkout', [StripeController::class, 'checkout']);
Route::post('/checkout/session', [StripeController::class, 'createCheckoutSession']);
 Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');


Route::get('/paiment',[StripeController::class,'getPaiment']);

Route::get('/user/block/{id}', [HomeController::class, 'block'])->name('user.block');
Route::get('/user/unblock/{id}', [HomeController::class, 'unblock'])->name('user.unblock');

Route::get('/paiement/pdf', [PaiementController::class, 'exportPaiement']);

Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');

Route::get('dash',[DashController::class,'getdash']);


Route::get('/profil', function () {
    return view('profil');
});

Route::get('/notification/{id}', [NotificationController::class, 'show']);

Route::get('/show-message/{id}', [ContactController::class, 'showMessage']);

Route::get('/chat', [GeminiController::class, 'index'])->name('chat.index');
Route::post('/chat', [GeminiController::class, 'chat'])->name('chat.gemini');

   
  Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en'])) {
        Session::put('locale', $locale);
        App::setLocale($locale);
    }

    return redirect()->back();
})->name('lang.switch');

 
     Route::get('/fr/liste-admin', [AdminController::class, 'getAdmin'])->name('admin.list.fr');
Route::get('/en/admin-list', [AdminController::class, 'getAdmin'])->name('admin.list.en');
     // FR
Route::get('/fr/ajouter-admin', function () {
    return view('ajouter-admin');
})->name('admin.add.fr');

// EN
Route::get('/en/add-admin', function () {
    return view('ajouter-admin');
})->name('admin.add.en');

     Route::get('/fr/liste-medecin', [MedecinController::class, 'getMedecin'])
    ->name('medecin.list.fr');

Route::get('/fr/ajouter-medecin', function () {
    return view('ajouter-medecin');
})->name('medecin.add.fr');


// EN
Route::get('/en/doctor-list', [MedecinController::class, 'getMedecin'])
    ->name('medecin.list.en');

Route::get('/en/add-doctor', function () {
    return view('ajouter-medecin');
})->name('medecin.add.en');

   // FR
Route::get('/fr/liste-patient', [PatientController::class, 'getPatient'])
    ->name('patient.list.fr');

// EN
Route::get('/en/patient-list', [PatientController::class, 'getPatient'])
    ->name('patient.list.en');

// FR
Route::get('/fr/ajouter-patient', function () {
    return view('ajouter-patient');
})->name('patient.add.fr');

// EN
Route::get('/en/add-patient', function () {
    return view('ajouter-patient');
})->name('patient.add.en');
     // FR
Route::get('/fr/liste-assurance', [AssuranceController::class, 'getAssurance'])
    ->name('assurance.list.fr');

// EN
Route::get('/en/insurance-list', [AssuranceController::class, 'getAssurance'])
    ->name('assurance.list.en');

// FR
Route::get('/fr/ajouter-assurance', function () {
    return view('ajouter-assurance');
})->name('assurance.add.fr');

// EN
Route::get('/en/add-insurance', function () {
    return view('ajouter-assurance');
})->name('assurance.add.en');
  
   // FR
Route::get('/fr/liste-diagnostic', [DiagonsticController::class, 'getdiagonstic'])
    ->name('diagnostic.list.fr');

// EN
Route::get('/en/diagnostic-list', [DiagonsticController::class, 'getdiagonstic'])
    ->name('diagnostic.list.en');

// FR
Route::get('/fr/ajouter-diagnostic', function () {
    return view('ajouter-diagonstic');
})->name('diagnostic.add.fr');

// EN
Route::get('/en/add-diagnostic', function () {
    return view('ajouter-diagonstic');
})->name('diagnostic.add.en');
    // FR
Route::get('/fr/liste-dossier-medicale', [DossierMedicalController::class, 'getdossiermedicale'])
    ->name('dossier.list.fr');

// EN
Route::get('/en/medical-records', [DossierMedicalController::class, 'getdossiermedicale'])
    ->name('dossier.list.en');

// FR
Route::get('/fr/ajouter-dossier-medicale', function () {
    return view('ajouter-dossier-medicale');
})->name('dossier.add.fr');

// EN
Route::get('/en/add-medical-record', function () {
    return view('ajouter-dossier-medicale');
})->name('dossier.add.en');
  

   // FR
Route::get('/fr/liste-message', [MessageController::class, 'getMessage'])
    ->name('message.list.fr');

// EN
Route::get('/en/message-list', [MessageController::class, 'getMessage'])
    ->name('message.list.en');

// FR
Route::get('/fr/ajouter-message', function () {
    return view('ajouter-message');
})->name('message.add.fr');

// EN
Route::get('/en/add-message', function () {
    return view('ajouter-message');
})->name('message.add.en');

   // FR
Route::get('/fr/liste-prescription', [PrescriptionController::class, 'getPrescription'])
    ->name('prescription.list.fr');

// EN
Route::get('/en/prescription-list', [PrescriptionController::class, 'getPrescription'])
    ->name('prescription.list.en');

// FR
Route::get('/fr/ajouter-prescription', function () {
    return view('ajouter-prescription');
})->name('prescription.add.fr');

// EN
Route::get('/en/add-prescription', function () {
    return view('ajouter-prescription');
})->name('prescription.add.en');

  
// FR
Route::get('/fr/liste-rendez-vous', [RendezVousController::class, 'getRendezVous'])
    ->name('rendezvous.list.fr');

// EN
Route::get('/en/appointments', [RendezVousController::class, 'getRendezVous'])
    ->name('rendezvous.list.en');

// FR
Route::get('/fr/ajouter-rendez-vous', function () {
    return view('ajouter-rendez-vous');
})->name('rendezvous.add.fr');

// EN
Route::get('/en/add-appointment', function () {
    return view('ajouter-rendez-vous');
})->name('rendezvous.add.en');

  // FR
Route::get('/fr/liste-specialite', [SpecialiteController::class, 'getSpecialite'])
    ->name('specialite.list.fr');

// EN
Route::get('/en/specialty-list', [SpecialiteController::class, 'getSpecialite'])
    ->name('specialite.list.en');

// FR
Route::get('/fr/ajouter-specialite', function () {
    return view('ajouter-specialite');
})->name('specialite.add.fr');

// EN
Route::get('/en/add-specialty', function () {
    return view('ajouter-specialite');
})->name('specialite.add.en');


Route::post('/show-qr', [CustomLoginController::class, 'showQr'])->name('show.qr');
Route::post('/login/verify-2fa', [CustomLoginController::class, 'verify2fa'])->name('login.verify2fa');


Route::get('/front', function () {
    return view('front.index');
});

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');



Route::get('/prescription', [PrescriptionController::class, 'create'])->name('prescription.create');
Route::post('/prescription', [PrescriptionController::class, 'store'])->name('prescription.store');

Route::get('/doctors', [FrontDoctorController::class, 'index'])->name('front.doctors');
Route::get('/doctor/{id}', [FrontDoctorController::class, 'show'])->name('doctor.profile');

Route::get('/front/doctors/{id}', [FrontDoctorController::class, 'show'])
    ->name('front.doctors.show');

Route::get('/front/doctors/{id}/rendez-vous', [FrontRendezVousController::class, 'create'])
    ->name('front.rdv.create');

 

    
Route::get('/dashboard-patient', function () {
    return view('front.dashboard-patient');

})->middleware('auth')->name('dashboard.patient');
Route::get('/front/doctors/{id}/rendez-vous', [FrontRendezVousController::class, 'create'])
    ->middleware('auth')
    ->name('front.rdv.create');

Route::post('/front/doctors/{id}/rendez-vous', [FrontRendezVousController::class, 'store'])
    ->middleware('auth')
    ->name('front.rdv.store');

    Route::get('/front/rendezvous/{id}', function ($id) {
    return "Formulaire rendez-vous médecin ID : " . $id;
})->name('front.rendezvous');
