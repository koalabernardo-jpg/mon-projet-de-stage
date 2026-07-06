@extends('layouts.app')

@section('title', 'Catégories')
@section('page-title', 'Catégories de matériels')
@section('page-subtitle', 'Gérer les types d\'équipements')

@section('topbar-actions')
    <a href="{{ route('categories.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvelle catégorie
    </a>
@endsection

@section('content')
<div class="glass-card">
    <table class="glass-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Nb. matériels</th>
                <th>Créée le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $cat->nom }}</strong></td>
                <td>{{ $cat->description ?? '—' }}</td>
                <td>
                    <span class="badge-affecte">
                        {{ $cat->materiels_count }} matériel(s)
                    </span>
                </td>
                <td>{{ $cat->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('categories.edit', $cat) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $cat) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-glass btn-sm"
                                    style="color:#ef4444;border-color:#fecaca">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="bi bi-tags" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucune catégorie enregistrée</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection