<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Magasin;
use App\Models\Materiel;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with(['magasin', 'materiel'])
                    ->oldest()
                    ->get();
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $magasins  = Magasin::all();
        $materiels = Materiel::all();
        return view('stocks.create', compact('magasins', 'materiels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'magasin_id'   => 'required|exists:magasins,id',
            'materiel_id'  => 'required|exists:materiels,id',
            'quantite'     => 'required|integer|min:0',
            'stock_alerte' => 'required|integer|min:1',
        ]);

        // Vérifier si le stock existe déjà
        $existe = Stock::where('magasin_id',  $request->magasin_id)
                       ->where('materiel_id', $request->materiel_id)
                       ->first();

        if ($existe) {
            return back()->withErrors([
                'materiel_id' => 'Ce matériel existe déjà dans ce magasin.'
            ])->withInput();
        }

        Stock::create($request->only(
            'magasin_id', 'materiel_id', 'quantite', 'stock_alerte'
        ));

        return redirect()->route('stocks.index')
                         ->with('success', 'Stock créé avec succès.');
    }

    public function edit(Stock $stock)
    {
        $magasins  = Magasin::all();
        $materiels = Materiel::all();
        return view('stocks.edit', compact('stock', 'magasins', 'materiels'));
    }

    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'quantite'     => 'required|integer|min:0',
            'stock_alerte' => 'required|integer|min:1',
        ]);

        $stock->update([
            'quantite'        => $request->quantite,
            'stock_alerte'    => $request->stock_alerte,
            'date_mise_a_jour'=> now(),
        ]);

        return redirect()->route('stocks.index')
                         ->with('success', 'Stock mis à jour.');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stocks.index')
                         ->with('success', 'Stock supprimé.');
    }
}