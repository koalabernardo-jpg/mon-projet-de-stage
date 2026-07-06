<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::withCount('roles')
                         ->orderBy('module')
                         ->orderBy('nom')
                         ->get()
                         ->groupBy('module');
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $modules = Permission::distinct()->pluck('module')->sort()->values();
        return view('permissions.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:permissions,nom',
            'description' => 'nullable|string|max:255',
            'module'      => 'required|string|max:100',
        ]);

        Permission::create($request->only('nom', 'description', 'module'));

        return redirect()->route('permissions.index')
                         ->with('success', 'Permission créée.');
    }

    public function edit(Permission $permission)
    {
        $modules = Permission::distinct()->pluck('module')->sort()->values();
        return view('permissions.edit', compact('permission', 'modules'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'nom'         => 'required|string|max:100|unique:permissions,nom,' . $permission->id,
            'description' => 'nullable|string|max:255',
            'module'      => 'required|string|max:100',
        ]);

        $permission->update($request->only('nom', 'description', 'module'));

        return redirect()->route('permissions.index')
                         ->with('success', 'Permission mise à jour.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')
                         ->with('success', 'Permission supprimée.');
    }
}