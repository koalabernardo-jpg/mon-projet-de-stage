@extends('layouts.app')

@section('title', 'Matériels')
@section('page-title', 'Matériels')
@section('page-subtitle', 'Liste de tous les équipements')

@section('topbar-actions')
    <a href="{{ route('materiels.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouveau matériel
    </a>
@endsection

@section('content')
<div class="glass-card">
    <!-- Filtres -->
    <div class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" id="searchInput" class="form-control-glass"
               placeholder="🔍 Rechercher..." style="max-width:250px">
        <select id="filterStatut" class="form-control-glass" style="max-width:180px">
            <option value="">Tous les statuts</option>
            <option value="disponible">Disponible</option>
            <option value="affecte">Affecté</option>
            <option value="en_panne">En panne</option>
            <option value="au_rebut">Au rebut</option>
        </select>
    </div>

    <table class="glass-table" id="materielTable">
        <thead>
            <tr>
                <th>Code</th>
                <th>Désignation</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materiels as $materiel)
            <tr>
                <td><code>{{ $materiel->code_unique }}</code></td>
                <td><strong>{{ $materiel->designation }}</strong></td>
                <td>{{ $materiel->categorie }}</td>
                <td>
                    <span class="badge-{{ $materiel->statut }}">
                        {{ ucfirst(str_replace('_', ' ', $materiel->statut)) }}
                    </span>
                </td>
                <td>{{ $materiel->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('materiels.show', $materiel) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('materiels.edit', $materiel) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('materiels.destroy', $materiel) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce matériel ?')">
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
                    <i class="bi bi-laptop" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun matériel enregistré</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    // Recherche en temps réel
    document.getElementById('searchInput').addEventListener('input', filterTable);
    document.getElementById('filterStatut').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const statut = document.getElementById('filterStatut').value.toLowerCase();
        const rows   = document.querySelectorAll('#materielTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const matchSearch = text.includes(search);
            const matchStatut = statut === '' || text.includes(statut);
            row.style.display = matchSearch && matchStatut ? '' : 'none';
        });
    }
</script>
@endpush