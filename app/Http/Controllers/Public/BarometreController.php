<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\KpiValeur;
use Illuminate\View\View;

class BarometreController extends Controller
{
    public function accueil(): View
    {
        return view('public.accueil');
    }

    public function index(): View
    {
        // Dernières valeurs publiées, tous opérateurs confondus
        $periodes = KpiValeur::query()
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        return view('public.barometre', compact('periodes'));
    }

    public function periode(string $periode): View
    {
        $valeurs = KpiValeur::with(['definition', 'operateur', 'region'])
            ->where('periode', $periode)
            ->get();

        return view('public.periode', compact('periode', 'valeurs'));
    }
}
