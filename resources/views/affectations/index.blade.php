@extends('layouts.app')

@section('title', 'Affectations')
@section('page-title', 'Affectations')
@section('page-subtitle', 'Attribution des équipements aux agents')

@section('topbar-actions')
    <a href="{{ route('affectations.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvelle affectation
    </a>
@endsection

@section('content')
<div class="glass-card">

    <div class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher..."
               style="max-width:250px">
        <select id="filterStatut" class="form-control-glass" style="max-width:200px">
            <option value="">Tous les statuts</option>
            <option value="en_cours">En cours</option>
            <option value="restitue">Restitué</option>
        </select>
    </div>

    <table class="glass-table" id="affTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Agent</th>
                <th>Service</th>
                <th>Date affectation</th>
                <th>Date restitution</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($affectations as $a)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $a->materiel->designation ?? '—' }}</strong>
                    <div style="font-size:11px;color:#64748b">
                        {{ $a->materiel->code_unique ?? '' }}
                    </div>
                </td>
                <td>{{ $a->agent->prenom ?? '' }} {{ $a->agent->nom ?? '—' }}</td>
                <td>{{ $a->agent->service_direction ?? '—' }}</td>
                <td>{{ $a->date_affectation->format('d/m/Y') }}</td>
                <td>
                    {{ $a->date_restitution_prevue
                       ? $a->date_restitution_prevue->format('d/m/Y')
                       : '—' }}
                </td>
                <td>
                    <span class="badge-{{ $a->statut }}">
                        {{ $a->statut === 'en_cours' ? 'En cours' : 'Restitué' }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('affectations.show', $a) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('affectations.edit', $a) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('affectations.destroy', $a) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette affectation ?')">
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
                    <i class="bi bi-person-check"
                       style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucune affectation enregistrée</div>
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
    document.getElementById('filterStatut').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const statut = document.getElementById('filterStatut').value.toLowerCase();
        const rows   = document.querySelectorAll('#affTable tbody tr');
        rows.forEach(row => {
            const text        = row.textContent.toLowerCase();
            const matchSearch = text.includes(search);
            const matchStatut = statut === '' || text.includes(statut);
            row.style.display = matchSearch && matchStatut ? '' : 'none';
        });
    }
</script>
@endpush