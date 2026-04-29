<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
  public function create()
{
    return view('front.contact');

}
    public function getContact()
    {
        $contact = Contact::latest()->get();
        return view('liste-contact', ['data' => $contact]);
    }

    public function getContactId($id)
    {
        $contact = Contact::findOrFail($id);

        // marquer le message comme lu
        $contact->lire = 1;
        $contact->save();

        return view('afficher-message', ['data' => $contact]);
    }

    public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'sujet' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    $contact = new Contact();
    $contact->name  = $request->name;
    $contact->email = $request->email;
    $contact->sujet = $request->sujet;
    $contact->message = $request->message;
    $contact->lire  = 0;
    $contact->save();

    return redirect()->back()->with('message', 'Message envoyé avec succès');
}
        
    public function showMessage($id)
{
    $message = Contact::findOrFail($id);
    return view('show-message', compact('message'));
}
}