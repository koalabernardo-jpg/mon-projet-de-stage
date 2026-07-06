<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use Illuminate\Http\Request;

class MagasinController extends Controller
{
    public function index()
    {
        $magasins = Magasin::withCount('stocks')->oldest()->get();
        return view('magasins.index', compact('magasins'));
    }

    public function create()
    {
        return view('magasins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:magasins,nom',
            'localisation'=> 'nullable|string|max:150',
        ]);

        Magasin::create($request->only('nom', 'localisation'));

        return redirect()->route('magasins.index')
                         ->with('success', 'Magasin créé avec succès.');
    }

    public function edit(Magasin $magasin)
    {
        return view('magasins.edit', compact('magasin'));
    }

    public function update(Request $request, Magasin $magasin)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:magasins,nom,' . $magasin->id,
            'localisation'=> 'nullable|string|max:150',
        ]);

        $magasin->update($request->only('nom', 'localisation'));

        return redirect()->route('magasins.index')
                         ->with('success', 'Magasin modifié avec succès.');
    }

    public function destroy(Magasin $magasin)
    {
        $magasin->delete();
        return redirect()->route('magasins.index')
                         ->with('success', 'Magasin supprimé.');
    }
}