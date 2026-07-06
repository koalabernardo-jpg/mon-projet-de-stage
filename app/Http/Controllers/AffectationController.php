<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Materiel;
use App\Models\Agent;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    public function index()
    {
        $affectations = Affectation::with(['materiel', 'agent'])
                          ->oldest()
                          ->get();
        return view('affectations.index', compact('affectations'));
    }

    public function create()
    {
        $materiels = Materiel::where('statut', 'disponible')->get();
        $agents    = Agent::all();
        return view('affectations.create', compact('materiels', 'agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materiel_id'           => 'required|exists:materiels,id',
            'agent_id'              => 'required|exists:agents,id',
            'date_affectation'      => 'required|date',
            'date_restitution_prevue' => 'nullable|date|after:date_affectation',
        ]);

        // Changer le statut du matériel
        $materiel = Materiel::findOrFail($request->materiel_id);
        $materiel->update(['statut' => 'affecte']);

        Affectation::create($request->only(
            'materiel_id',
            'agent_id',
            'date_affectation',
            'date_restitution_prevue'
        ));

        return redirect()->route('affectations.index')
                         ->with('success', 'Affectation créée avec succès.');
    }

    public function show(Affectation $affectation)
    {
        $affectation->load(['materiel', 'agent']);
        return view('affectations.show', compact('affectation'));
    }

    public function edit(Affectation $affectation)
    {
        $materiels = Materiel::all();
        $agents    = Agent::all();
        return view('affectations.edit', compact('affectation', 'materiels', 'agents'));
    }

    public function update(Request $request, Affectation $affectation)
    {
        $request->validate([
            'date_affectation'        => 'required|date',
            'date_restitution_prevue' => 'nullable|date|after:date_affectation',
            'statut'                  => 'required|in:en_cours,restitue',
        ]);

        // Si restitué, remettre le matériel disponible
        if ($request->statut === 'restitue' && $affectation->statut !== 'restitue') {
            $affectation->materiel->update(['statut' => 'disponible']);
        }

        $affectation->update($request->only(
            'date_affectation',
            'date_restitution_prevue',
            'statut'
        ));

        return redirect()->route('affectations.index')
                         ->with('success', 'Affectation mise à jour.');
    }

    public function destroy(Affectation $affectation)
    {
        // Remettre le matériel disponible
        $affectation->materiel->update(['statut' => 'disponible']);
        $affectation->delete();

        return redirect()->route('affectations.index')
                         ->with('success', 'Affectation supprimée.');
    }
}