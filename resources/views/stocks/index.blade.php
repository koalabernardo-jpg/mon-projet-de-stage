@extends('layouts.app')

@section('title', 'Stocks')
@section('page-title', 'Gestion des stocks')
@section('page-subtitle', 'État des stocks par magasin')

@section('topbar-actions')
    <a href="{{ route('stocks.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouveau stock
    </a>
@endsection

@section('content')
<div class="glass-card">

    <div class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher..."
               style="max-width:250px">
        <select id="filterAlerte" class="form-control-glass" style="max-width:200px">
            <option value="">Tous les stocks</option>
            <option value="alerte">En alerte uniquement</option>
        </select>
    </div>

    <table class="glass-table" id="stockTable">
        <thead>
            <tr>
                <th>Matériel</th>
                <th>Magasin</th>
                <th>Quantité</th>
                <th>Seuil alerte</th>
                <th>Niveau</th>
                <th>Mis à jour</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $stock)
            @php
                $pct     = $stock->stock_alerte > 0
                           ? min(100, round($stock->quantite / $stock->stock_alerte * 100))
                           : 100;
                $color   = $pct <= 50 ? '#ef4444' : ($pct <= 100 ? '#f59e0b' : '#22c55e');
                $alerte  = $stock->enAlerte();
            @endphp
            <tr class="{{ $alerte ? 'alerte-row' : '' }}">
                <td>
                    <strong>{{ $stock->materiel->designation ?? '—' }}</strong>
                    <div style="font-size:11px;color:#64748b">
                        {{ $stock->materiel->code_unique ?? '' }}
                    </div>
                </td>
                <td>{{ $stock->magasin->nom ?? '—' }}</td>
                <td>
                    <strong style="color:{{ $alerte ? '#ef4444' : 'inherit' }}">
                        {{ $stock->quantite }}
                    </strong>
                </td>
                <td>{{ $stock->stock_alerte }}</td>
                <td style="min-width:120px">
                    <div style="height:6px;border-radius:3px;
                                background:rgba(0,0,0,0.08);overflow:hidden">
                        <div style="height:100%;width:{{ $pct }}%;
                                    background:{{ $color }};border-radius:3px;
                                    transition:width 0.5s ease"></div>
                    </div>
                    @if($alerte)
                        <div style="font-size:10px;color:#ef4444;margin-top:2px">
                            ⚠️ Stock critique
                        </div>
                    @endif
                </td>
                <td>
                    {{ $stock->date_mise_a_jour
                       ? $stock->date_mise_a_jour->format('d/m/Y')
                       : '—' }}
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('stocks.edit', $stock) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('stocks.destroy', $stock) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce stock ?')">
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
                    <i class="bi bi-archive" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun stock enregistré</div>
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
    document.getElementById('filterAlerte').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const alerte = document.getElementById('filterAlerte').value;
        const rows   = document.querySelectorAll('#stockTable tbody tr');

        rows.forEach(row => {
            const text         = row.textContent.toLowerCase();
            const matchSearch  = text.includes(search);
            const matchAlerte  = alerte === ''
                                 || (alerte === 'alerte' && row.classList.contains('alerte-row'));
            row.style.display  = matchSearch && matchAlerte ? '' : 'none';
        });
    }
</script>
@endpush