<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('materiels')->oldest()->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:categories,nom',
            'description' => 'nullable|string|max:255',
        ]);

        Categorie::create($request->only('nom', 'description'));

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(Categorie $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:categories,nom,' . $categorie->id,
            'description' => 'nullable|string|max:255',
        ]);

        $categorie->update($request->only('nom', 'description'));

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->materiels()->count() > 0) {
            return back()->with('error',
                'Impossible de supprimer : ' . $categorie->materiels()->count() .
                ' matériel(s) utilisent cette catégorie.'
            );
        }

        $categorie->delete();
        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie supprimée.');
    }
}