<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FrontDoctorController extends Controller
{
    public function index()
{
    $specialites = User::where('role', 'medecin')
        ->get()
        ->groupBy('biographie'); // ← هنا spécialité

    return view('front.doctors', compact('specialites'));
}

    public function show($id)
    {
        $docteur = User::findOrFail($id);

        return view('front.doctor-profile', compact('docteur'));
    }
}