<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Affectation;
use App\Models\Stock;
use App\Models\Rebut;
use App\Models\MouvementStock;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMateriels    = Materiel::count();
        $affectationsActives = Affectation::where('statut', 'en_cours')->count();
        $stocksEnAlerte    = Stock::whereColumn('quantite', '<=', 'stock_alerte')->count();
        $rebutsEnAttente   = Rebut::whereNull('valide_par')->count();

        $derniersMouvements = MouvementStock::with(['materiel', 'magasin'])
                                ->latest()
                                ->take(5)
                                ->get();

        $stocksCritiques = Stock::with(['materiel', 'magasin'])
                            ->whereColumn('quantite', '<=', 'stock_alerte')
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalMateriels',
            'affectationsActives',
            'stocksEnAlerte',
            'rebutsEnAttente',
            'derniersMouvements',
            'stocksCritiques'
        ));
    }
}