<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\MagasinController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MouvementStockController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\RebutController;

// Page d'accueil → login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes protégées (tous les rôles connectés)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Magasins — admin et magasinier
    Route::middleware(['magasinier'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/{user}/role', [UserController::class, 'changerRole'])->name('users.role');
        Route::resource('categories', CategorieController::class);
        Route::resource('magasins', MagasinController::class);
        Route::resource('materiels', MaterielController::class);
        Route::resource('stocks', StockController::class);
        Route::resource('mouvements', MouvementStockController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        
    });

    Route::prefix('rapports')->name('rapports.')->group(function () {
    Route::get('/', [RapportController::class, 'index'])->name('index');
    Route::get('/etat-stock', [RapportController::class, 'etatStock'])->name('etat-stock');
    Route::get('/affectations', [RapportController::class, 'affectationsActives'])->name('affectations');
    Route::get('/rebuts', [RapportController::class, 'historiqueRebuts'])->name('rebuts');
    Route::get('/mouvements', [RapportController::class, 'mouvementsMois'])->name('mouvements');
});

    // Affectationsadmin seulement
    Route::middleware(['admin'])->group(function () {
        Route::resource('affectations', AffectationController::class);
        Route::resource('rebuts', RebutController::class);
        Route::post('rebuts/{rebut}/valider', [RebutController::class, 'valider'])
            ->name('rebuts.valider');
        Route::resource('agents', AgentController::class);
    });

});

require __DIR__.'/auth.php';