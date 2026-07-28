<?php

use App\Jobs\CalculKpiJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Planification : calcul mensuel des indicateurs BAROMTIC
|--------------------------------------------------------------------------
| Le 1er de chaque mois à 02:00, on calcule les KPI du mois précédent
| (panel rotatif mensuel — cf. diagramme de séquence du mémoire).
*/

Schedule::call(function () {
    $periode = now()->subMonth()->format('Y-m');
    CalculKpiJob::dispatch($periode);
})->monthlyOn(1, '02:00')->name('calcul-kpi-mensuel');
