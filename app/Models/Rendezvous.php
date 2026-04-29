<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendezvouses';

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date',
        'heure',
        'type_consultation',
        'motif',
        'statut',
        'lien_visio',
        
    ];
}