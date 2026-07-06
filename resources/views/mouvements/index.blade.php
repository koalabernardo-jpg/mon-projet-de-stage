@extends('layouts.app')

@section('title', 'Mouvements de stock')
@section('page-title', 'Mouvements de stock')
@section('page-subtitle', 'Historique des entrées et sorties')

@section('topbar-actions')
    <a href="{{ route('mouvements.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouveau mouvement
    </a>
@endsection

@section('content')
<div class="glass-card">

    <!-- Filtres -->
    <div class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher..."
               style="max-width:250px">
        <select id="filterType" class="form-control-glass" style="max-width:180px">
            <option value="">Tous les types</option>
            <option value="entree">Entrées</option>
            <option value="sortie">Sorties</option>
        </select>
    </div>

    <table class="glass-table" id="mouvTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Magasin</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Motif</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mouvements as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td><strong>{{ $m->materiel->designation ?? '—' }}</strong>
                    <div style="font-size:11px;color:#64748b">
                        {{ $m->materiel->code_unique ?? '' }}
                    </div>
                </td>
                <td>{{ $m->magasin->nom ?? '—' }}</td>
                <td>
                    @if($m->type_mouvement === 'entree')
                        <span class="badge-disponible">
                            <i class="bi bi-arrow-up"></i> Entrée
                        </span>
                    @else
                        <span class="badge-au_rebut">
                            <i class="bi bi-arrow-down"></i> Sortie
                        </span>
                    @endif
                </td>
                <td><strong>{{ $m->quantite }}</strong></td>
                <td>{{ $m->motif ?? '—' }}</td>
                <td>{{ $m->date_mouvement->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('mouvements.show', $m) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('mouvements.destroy', $m) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce mouvement ?')">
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
                <td colspan="8" class="text-center text-muted py-4">
                    <i class="bi bi-arrow-left-right"
                       style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun mouvement enregistré</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', filterTable);
    document.getElementById('filterType').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const type   = document.getElementById('filterType').value.toLowerCase();
        const rows   = document.querySelectorAll('#mouvTable tbody tr');

        rows.forEach(row => {
            const text       = row.textContent.toLowerCase();
            const matchSearch = text.includes(search);
            const matchType  = type === '' || text.includes(type);
            row.style.display = matchSearch && matchType ? '' : 'none';
        });
    }
</script>
@endpush