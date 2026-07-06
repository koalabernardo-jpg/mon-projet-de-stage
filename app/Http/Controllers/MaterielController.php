<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Categorie;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function index()
    {
        $materiels = Materiel::oldest()->get();
        return view('materiels.index', compact('materiels'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('materiels.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code_unique'  => 'required|string|max:50|unique:materiels,code_unique',
            'designation'  => 'required|string|max:150',
            'categorie_id'    => 'required|exists:categories,id',
            'statut'       => 'required|in:disponible,affecte,en_panne,au_rebut',
        ]);

        Materiel::create($request->only(
            'code_unique', 'designation', 'categorie_id', 'statut'
        ));

        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel ajouté avec succès.');
    }

    public function show(Materiel $materiel)
    {
        $materiel->load(['affectations.agent', 'mouvements.magasin', 'rebut']);
        return view('materiels.show', compact('materiel'));
    }

    public function edit(Materiel $materiel)
    {
        $categories = Categorie::all();
        return view('materiels.edit', compact('materiel', 'categories'));
    }

    public function update(Request $request, Materiel $materiel)
    {
        $request->validate([
            'code_unique'  => 'required|string|max:50|unique:materiels,code_unique,' . $materiel->id,
            'designation'  => 'required|string|max:150',
            'categorie'    => 'required|string|max:100',
            'statut'       => 'required|in:disponible,affecte,en_panne,au_rebut',
        ]);

        $materiel->update($request->only(
            'code_unique', 'designation', 'categorie', 'statut'
        ));

        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel modifié avec succès.');
    }

    public function destroy(Materiel $materiel)
    {
        $materiel->delete();
        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel supprimé.');
    }
}