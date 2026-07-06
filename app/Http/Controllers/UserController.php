<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('agent')->latest()->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $agents = Agent::all();
        return view('users.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:dg,admin,magasinier,agent',
            'agent_id'  => 'nullable|exists:agents,id',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'agent_id' => $request->agent_id,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'Compte utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        $agents = Agent::all();
        return view('users.edit', compact('user', 'agents'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:dg,admin,magasinier,agent',
            'agent_id' => 'nullable|exists:agents,id',
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'agent_id' => $request->agent_id,
        ];

        // Changer le mot de passe seulement si renseigné
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'Compte mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        // Empêcher de supprimer son propre compte
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('users.index')
                         ->with('success', 'Compte supprimé.');
    }

    public function changerRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:dg,admin,magasinier,agent',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }
}