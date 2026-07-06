@extends('layouts.app')

@section('title', 'Permissions')
@section('page-title', 'Gestion des permissions')
@section('page-subtitle', 'Droits d\'accès par module')

@section('topbar-actions')
    <a href="{{ route('permissions.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvelle permission
    </a>
@endsection

@section('content')
@foreach($permissions as $module => $perms)
<div class="glass-card mb-3">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
        <div style="font-weight:700;font-size:14px;color:#1e3a5f;
                    display:flex;align-items:center;gap:8px">
            <i class="bi bi-folder" style="color:#0ea5e9"></i>
            {{ $module }}
        </div>
        <span class="badge-affecte">{{ $perms->count() }} permission(s)</span>
    </div>
    <table class="glass-table">
        <thead>
            <tr>
                <th>Permission</th>
                <th>Description</th>
                <th>Utilisée par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perms as $perm)
            <tr>
                <td><code style="background:rgba(14,165,233,0.08);color:#0ea5e9;
                                  padding:2px 8px;border-radius:6px;font-size:11px">
                    {{ $perm->nom }}
                </code></td>
                <td>{{ $perm->description ?? '—' }}</td>
                <td>
                    <span class="badge-affecte">{{ $perm->roles_count }} rôle(s)</span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('permissions.edit', $perm) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('permissions.destroy', $perm) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette permission ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-glass btn-sm"
                                    style="color:#ef4444;border-color:#fecaca">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endforeach
@endsection