<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BarometreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [BarometreController::class, 'accueil'])->name('accueil');
Route::get('/barometre', [BarometreController::class, 'index'])->name('barometre.index');
Route::get('/barometre/{periode}', [BarometreController::class, 'periode'])->name('barometre.periode');

/*
|--------------------------------------------------------------------------
| Espace authentifié (tableau de bord)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Espace administration (rôle admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Les contrôleurs de ressources seront branchés ici
        // (enquêtes, questionnaires, opérateurs, KPI...) dans Claude Code.
    });

require __DIR__.'/auth.php';
