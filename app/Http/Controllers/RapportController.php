<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Affectation;
use App\Models\Rebut;
use App\Models\Materiel;
use App\Models\MouvementStock;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_materiels'      => Materiel::count(),
            'total_stocks'         => Stock::count(),
            'affectations_actives' => Affectation::where('statut', 'en_cours')->count(),
            'rebuts_en_attente'    => Rebut::whereNull('valide_par')->count(),
        ];

        return view('rapports.index', compact('stats'));
    }

    public function etatStock()
    {
        $stocks = Stock::with(['magasin', 'materiel.categorie'])
                    ->orderBy('magasin_id')
                    ->get();

        $pdf = Pdf::loadView('rapports.pdf.etat-stock', compact('stocks'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('etat-stock-' . now()->format('Y-m-d') . '.pdf');
    }

    public function affectationsActives()
    {
        $affectations = Affectation::with(['materiel', 'agent'])
                          ->where('statut', 'en_cours')
                          ->orderBy('date_affectation', 'desc')
                          ->get();

        $pdf = Pdf::loadView('rapports.pdf.affectations', compact('affectations'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('affectations-actives-' . now()->format('Y-m-d') . '.pdf');
    }

    public function historiqueRebuts()
    {
        $rebuts = Rebut::with('materiel')
                    ->orderBy('date_mise_au_rebut', 'desc')
                    ->get();

        $pdf = Pdf::loadView('rapports.pdf.rebuts', compact('rebuts'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('historique-rebuts-' . now()->format('Y-m-d') . '.pdf');
    }

    public function mouvementsMois()
    {
        $mouvements = MouvementStock::with(['materiel', 'magasin'])
                        ->whereMonth('date_mouvement', now()->month)
                        ->whereYear('date_mouvement', now()->year)
                        ->orderBy('date_mouvement', 'desc')
                        ->get();

        $pdf = Pdf::loadView('rapports.pdf.mouvements', compact('mouvements'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('mouvements-' . now()->format('Y-m') . '.pdf');
    }
}