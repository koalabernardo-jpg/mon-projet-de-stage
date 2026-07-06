<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['permissions', 'users'])->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('module')->orderBy('nom')->get()
                         ->groupBy('module');
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:roles,nom',
            'description' => 'nullable|string|max:255',
            'couleur'     => 'required|string|max:20',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create($request->only('nom', 'description', 'couleur'));
        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('roles.index')
                         ->with('success', 'Rôle créé avec succès.');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('module')->orderBy('nom')->get()
                         ->groupBy('module');
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:roles,nom,' . $role->id,
            'description' => 'nullable|string|max:255',
            'couleur'     => 'required|string|max:20',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update($request->only('nom', 'description', 'couleur'));
        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('roles.index')
                         ->with('success', 'Rôle mis à jour.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error',
                'Impossible de supprimer : ' . $role->users()->count() .
                ' utilisateur(s) ont ce rôle.'
            );
        }
        $role->delete();
        return redirect()->route('roles.index')
                         ->with('success', 'Rôle supprimé.');
    }
}