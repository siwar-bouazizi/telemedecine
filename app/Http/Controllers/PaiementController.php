<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Paiement;

class PaiementController extends Controller
{
    public function exportPaiement()
    {
        $transactions = Paiement::all();

        $pdf = Pdf::loadView('paiement_pdf', compact('transactions'));

        return $pdf->download('transactions.pdf');
    }
}