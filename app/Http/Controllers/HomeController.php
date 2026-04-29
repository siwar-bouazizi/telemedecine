<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        //return view('home');
     if (Auth::user()->role == 'admin') {
    return redirect('/liste-admin');

} elseif (Auth::user()->role == 'medecin') {
    return redirect('/liste-medecin');

} elseif (Auth::user()->role == 'patient') {
    return redirect('/liste-patient');

} elseif (Auth::user()->role == 'assurance') {
    return redirect('/liste-assurance');

} elseif (Auth::user()->role == 'message') {
    return redirect('/liste-message');

} elseif (Auth::user()->role == 'dossiermedicale') {
    return redirect('/liste-dossier-medicale');

} elseif (Auth::user()->role == 'prescription') {
    return redirect('/liste-prescription');

} elseif (Auth::user()->role == 'paiment') {
    return redirect('/liste-paiment');

} elseif (Auth::user()->role == 'rendezvous') {
    return redirect('/liste-rendez-vous');

} elseif (Auth::user()->role == 'diagnostic') {
    return redirect('/liste-diagnostic');

} else {
    return redirect('/');
}
    }
    

public function block($id)
{
    $user = User::findOrFail($id);

    //  Interdire admin et contact
    if (in_array($user->role, ['admin', 'contact'])) {
        return back()->with('error', 'Impossible de bloquer admin ou contact');
    }

    // Bloquer les autres
    $user->blocked = 1;
    $user->save();

    return back()->with('success', 'Utilisateur bloqué avec succès');
}
public function unblock($id)
{
    $user = User::findOrFail($id);

    if (in_array($user->role, ['admin', 'contact'])) {
        return back()->with('error', 'Impossible de débloquer admin ou contact');
    }

    $user->blocked = 0;
    $user->save();

    return back()->with('success', 'Utilisateur débloqué avec succès');
}
}







