<?php

namespace App\Http\Controllers;

use App\Models\Enquete;
use App\Models\KpiValeur;
use App\Models\Operateur;
use App\Models\Reclamation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'enquetes' => Enquete::count(),
            'operateurs' => Operateur::count(),
            'kpi_valeurs' => KpiValeur::count(),
            'reclamations' => Reclamation::count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
