@extends('layouts.app')

@section('title', 'Rôles')
@section('page-title', 'Gestion des rôles')
@section('page-subtitle', 'Définir les niveaux d\'accès')

@section('topbar-actions')
    <a href="{{ route('roles.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouveau rôle
    </a>
@endsection

@section('content')
<div class="row g-3">
    @forelse($roles as $role)
    <div class="col-md-6">
        <div class="glass-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:42px;height:42px;border-radius:12px;
                                background:{{ $role->couleur }}22;
                                display:flex;align-items:center;justify-content:center;
                                font-size:18px">
                        <i class="bi bi-shield-check" style="color:{{ $role->couleur }}"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:15px">{{ $role->nom }}</div>
                        <div style="font-size:12px;color:#64748b">{{ $role->description ?? '—' }}</div>
                    </div>
                </div>
                <span style="background:{{ $role->couleur }}22;color:{{ $role->couleur }};
                             padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600">
                    {{ $role->users_count }} utilisateur(s)
                </span>
            </div>

            <!-- Permissions du rôle -->
            <div style="margin-bottom:14px">
                <div style="font-size:11px;color:#64748b;margin-bottom:8px;font-weight:600;
                             text-transform:uppercase;letter-spacing:0.05em">
                    {{ $role->permissions_count }} permission(s)
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:5px">
                    @foreach($role->permissions->take(6) as $perm)
                    <span style="background:rgba(14,165,233,0.08);color:#0ea5e9;
                                 padding:2px 8px;border-radius:6px;font-size:10px">
                        {{ $perm->nom }}
                    </span>
                    @endforeach
                    @if($role->permissions->count() > 6)
                    <span style="background:rgba(100,116,139,0.1);color:#64748b;
                                 padding:2px 8px;border-radius:6px;font-size:10px">
                        +{{ $role->permissions->count() - 6 }} autres
                    </span>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('roles.edit', $role) }}" class="btn-primary-glass">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
                <form action="{{ route('roles.destroy', $role) }}"
                      method="POST"
                      onsubmit="return confirm('Supprimer ce rôle ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-glass"
                            style="color:#ef4444;border-color:#fecaca">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="glass-card text-center py-4 text-muted">
            <i class="bi bi-shield" style="font-size:2rem;opacity:.3"></i>
            <div class="mt-2">Aucun rôle créé</div>
        </div>
    </div>
    @endforelse
</div>
@endsection