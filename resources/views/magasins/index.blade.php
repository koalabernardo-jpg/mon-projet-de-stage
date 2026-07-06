@extends('layouts.app')

@section('title', 'Magasins')
@section('page-title', 'Magasins')
@section('page-subtitle', 'Liste de tous les sites de stockage')

@section('topbar-actions')
    <a href="{{ route('magasins.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouveau magasin
    </a>
@endsection

@section('content')
<div class="glass-card">
    <table class="glass-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Localisation</th>
                <th>Nb. stocks</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($magasins as $magasin)
            <tr>
                <td>{{ $magasin->id }}</td>
                <td><strong>{{ $magasin->nom }}</strong></td>
                <td>{{ $magasin->localisation ?? '—' }}</td>
                <td>
                    <span class="badge-affecte">{{ $magasin->stocks_count }}</span>
                </td>
                <td>{{ $magasin->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('magasins.edit', $magasin) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('magasins.destroy', $magasin) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce magasin ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-glass btn-sm"
                                    style="color:#ef4444; border-color:#fecaca">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="bi bi-building" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun magasin enregistré</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection