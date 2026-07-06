<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::withCount('affectations')->oldest()->get();
        return view('agents.index', compact('agents'));
    }

    public function create()
    {
        return view('agents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'               => 'required|string|max:100',
            'prenom'            => 'required|string|max:100',
            'service_direction' => 'required|string|max:100',
        ]);

        Agent::create($request->only('nom', 'prenom', 'service_direction'));

        return redirect()->route('agents.index')
                         ->with('success', 'Agent ajouté avec succès.');
    }

    public function show(Agent $agent)
    {
        $agent->load(['affectations.materiel']);
        return view('agents.show', compact('agent'));
    }

    public function edit(Agent $agent)
    {
        return view('agents.edit', compact('agent'));
    }

    public function update(Request $request, Agent $agent)
    {
        $request->validate([
            'nom'               => 'required|string|max:100',
            'prenom'            => 'required|string|max:100',
            'service_direction' => 'required|string|max:100',
        ]);

        $agent->update($request->only('nom', 'prenom', 'service_direction'));

        return redirect()->route('agents.index')
                         ->with('success', 'Agent modifié avec succès.');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agents.index')
                         ->with('success', 'Agent supprimé.');
    }
}