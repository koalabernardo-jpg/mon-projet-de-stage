@extends('layouts.app')

@section('title', 'Rebuts')
@section('page-title', 'Gestion des rebuts')
@section('page-subtitle', 'Matériels déclarés irréparables')

@section('topbar-actions')
    <a href="{{ route('rebuts.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Déclarer un rebut
    </a>
@endsection

@section('content')
<div class="glass-card">

    <div class="d-flex gap-2 mb-3">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher..."
               style="max-width:250px">
        <select id="filterValide" class="form-control-glass" style="max-width:200px">
            <option value="">Tous</option>
            <option value="attente">En attente de validation</option>
            <option value="valide">Validés</option>
        </select>
    </div>

    <table class="glass-table" id="rebutTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Motif</th>
                <th>Date déclaration</th>
                <th>Validé par</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rebuts as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>
                    <strong>{{ $r->materiel->designation ?? '—' }}</strong>
                    <div style="font-size:11px;color:#64748b">
                        {{ $r->materiel->code_unique ?? '' }}
                    </div>
                </td>
                <td>{{ $r->motif_rebut }}</td>
                <td>{{ $r->date_mise_au_rebut->format('d/m/Y') }}</td>
                <td>{{ $r->valide_par ?? '—' }}</td>
                <td>
                    @if($r->valide_par)
                        <span class="badge-disponible">
                            <i class="bi bi-check-circle"></i> Validé
                        </span>
                    @else
                        <span class="badge-en_panne">
                            <i class="bi bi-clock"></i> En attente
                        </span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('rebuts.show', $r) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if(!$r->valide_par)
                            <form action="{{ route('rebuts.valider', $r) }}"
                                  method="POST"
                                  onsubmit="return confirm('Valider ce rebut ?')">
                                @csrf
                                <button type="submit"
                                        class="btn-glass btn-sm"
                                        style="color:#22c55e;border-color:#bbf7d0"
                                        title="Valider le déclassement">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('rebuts.destroy', $r) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette fiche ?')">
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
                <td colspan="7" class="text-center text-muted py-4">
                    <i class="bi bi-trash" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun rebut déclaré</div>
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
    document.getElementById('filterValide').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const filtre = document.getElementById('filterValide').value;
        const rows   = document.querySelectorAll('#rebutTable tbody tr');

        rows.forEach(row => {
            const text        = row.textContent.toLowerCase();
            const matchSearch = text.includes(search);
            let   matchFiltre = true;

            if (filtre === 'attente') {
                matchFiltre = text.includes('en attente');
            } else if (filtre === 'valide') {
                matchFiltre = text.includes('validé');
            }
            row.style.display = matchSearch && matchFiltre ? '' : 'none';
        });
    }
</script>
@endpush