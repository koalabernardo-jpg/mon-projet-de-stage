<?php

namespace App\Http\Controllers;

use App\Models\Rebut;
use App\Models\Materiel;
use Illuminate\Http\Request;

class RebutController extends Controller
{
    public function index()
    {
        $rebuts = Rebut::with('materiel')->oldest()->get();
        return view('rebuts.index', compact('rebuts'));
    }

    public function create()
    {
        $materiels = Materiel::whereIn('statut', ['disponible', 'en_panne'])->get();
        return view('rebuts.create', compact('materiels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materiel_id'      => 'required|exists:materiels,id',
            'motif_rebut'      => 'required|string|max:255',
            'date_mise_au_rebut' => 'required|date',
        ]);

        // Vérifier qu'il n'y a pas déjà un rebut pour ce matériel
        $existe = Rebut::where('materiel_id', $request->materiel_id)->first();
        if ($existe) {
            return back()->withErrors([
                'materiel_id' => 'Un rebut existe déjà pour ce matériel.'
            ])->withInput();
        }

        // Changer le statut du matériel
        $materiel = Materiel::findOrFail($request->materiel_id);
        $materiel->update(['statut' => 'en_panne']);

        Rebut::create($request->only(
            'materiel_id', 'motif_rebut', 'date_mise_au_rebut'
        ));

        return redirect()->route('rebuts.index')
                         ->with('success', 'Fiche de rebut soumise avec succès.');
    }

    public function show(Rebut $rebut)
    {
        $rebut->load('materiel');
        return view('rebuts.show', compact('rebut'));
    }

    public function valider(Rebut $rebut)
    {
        // Validation CPM
        $rebut->update([
            'valide_par' => auth()->user()->name,
        ]);

        // Mettre le statut à au_rebut
        $rebut->materiel->update(['statut' => 'au_rebut']);

        return redirect()->route('rebuts.index')
                         ->with('success', 'Rebut validé et matériel déclassé.');
    }

    public function destroy(Rebut $rebut)
    {
        // Remettre disponible si pas encore validé
        if (!$rebut->valide_par) {
            $rebut->materiel->update(['statut' => 'disponible']);
        }
        $rebut->delete();

        return redirect()->route('rebuts.index')
                         ->with('success', 'Fiche de rebut supprimée.');
    }
}