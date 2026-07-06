<?php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Models\Magasin;
use App\Models\Materiel;
use App\Models\Stock;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    public function index()
    {
        $mouvements = MouvementStock::with(['materiel', 'magasin'])
                        ->oldest()
                        ->get();
        return view('mouvements.index', compact('mouvements'));
    }

    public function create()
    {
        $magasins  = Magasin::all();
        $materiels = Materiel::all();
        return view('mouvements.create', compact('magasins', 'materiels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'magasin_id'     => 'required|exists:magasins,id',
            'materiel_id'    => 'required|exists:materiels,id',
            'type_mouvement' => 'required|in:entree,sortie',
            'quantite'       => 'required|integer|min:1',
            'motif'          => 'nullable|string|max:255',
        ]);

        // Créer le mouvement
        MouvementStock::create($request->only(
            'magasin_id', 'materiel_id',
            'type_mouvement', 'quantite', 'motif'
        ));

        // Mettre à jour le stock
        $stock = Stock::firstOrCreate(
            [
                'magasin_id'  => $request->magasin_id,
                'materiel_id' => $request->materiel_id,
            ],
            ['quantite' => 0, 'stock_alerte' => 5]
        );

        if ($request->type_mouvement === 'entree') {
            $stock->quantite += $request->quantite;
        } else {
            if ($stock->quantite < $request->quantite) {
                return back()->withErrors([
                    'quantite' => 'Stock insuffisant. Quantité disponible : ' . $stock->quantite
                ])->withInput();
            }
            $stock->quantite -= $request->quantite;
        }

        $stock->date_mise_a_jour = now();
        $stock->save();

        return redirect()->route('mouvements.index')
                         ->with('success', 'Mouvement enregistré avec succès.');
    }

    public function show(MouvementStock $mouvement)
    {
        $mouvement->load(['materiel', 'magasin']);
        return view('mouvements.show', compact('mouvement'));
    }

    public function destroy(MouvementStock $mouvement)
    {
        $mouvement->delete();
        return redirect()->route('mouvements.index')
                         ->with('success', 'Mouvement supprimé.');
    }
}