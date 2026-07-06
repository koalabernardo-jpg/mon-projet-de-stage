@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Bienvenue, ' . auth()->user()->name)

@section('topbar-actions')
    <a href="{{ route('mouvements.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvelle entrée
    </a>
@endsection

@section('content')

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#0ea5e9">
            <div class="d-flex justify-content-between align-items-start">
                <div class="kpi-label">Total matériels</div>
                <div class="kpi-icon text-primary"><i class="bi bi-laptop"></i></div>
            </div>
            <div class="kpi-value">{{ $totalMateriels }}</div>
            <div class="kpi-trend"><i class="bi bi-box"></i> Tous statuts confondus</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#22c55e">
            <div class="d-flex justify-content-between align-items-start">
                <div class="kpi-label">Affectations actives</div>
                <div class="kpi-icon text-success"><i class="bi bi-person-check"></i></div>
            </div>
            <div class="kpi-value">{{ $affectationsActives }}</div>
            <div class="kpi-trend"><i class="bi bi-arrow-right"></i> En cours</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#f59e0b">
            <div class="d-flex justify-content-between align-items-start">
                <div class="kpi-label">Stocks en alerte</div>
                <div class="kpi-icon text-warning"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
            <div class="kpi-value">{{ $stocksEnAlerte }}</div>
            <div class="kpi-trend"><i class="bi bi-arrow-down"></i> Sous le seuil minimum</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#ef4444">
            <div class="d-flex justify-content-between align-items-start">
                <div class="kpi-label">Rebuts en attente</div>
                <div class="kpi-icon text-danger"><i class="bi bi-trash"></i></div>
            </div>
            <div class="kpi-value">{{ $rebutsEnAttente }}</div>
            <div class="kpi-trend"><i class="bi bi-clock"></i> Validation CPM requise</div>
        </div>
    </div>
</div>

<!-- Mouvements récents + Stocks critiques -->
<div class="row g-3">
    <div class="col-md-7">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Derniers mouvements</h6>
                <a href="{{ route('mouvements.index') }}" class="btn-glass btn-sm">Voir tout</a>
            </div>
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Matériel</th>
                        <th>Magasin</th>
                        <th>Type</th>
                        <th>Qté</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($derniersMouvements as $m)
                    <tr>
                        <td><strong>{{ $m->materiel->designation ?? '—' }}</strong></td>
                        <td>{{ $m->magasin->nom ?? '—' }}</td>
                        <td>
                            @if($m->type_mouvement === 'entree')
                                <span class="badge-disponible">↑ Entrée</span>
                            @else
                                <span class="badge-en_panne">↓ Sortie</span>
                            @endif
                        </td>
                        <td><strong>{{ $m->quantite }}</strong></td>
                        <td>{{ $m->date_mouvement->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Aucun mouvement</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">⚠️ Stocks en alerte</h6>
                <a href="{{ route('stocks.index') }}" class="btn-glass btn-sm">Voir tout</a>
            </div>
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Matériel</th>
                        <th>Magasin</th>
                        <th>Qté</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocksCritiques as $s)
                    <tr>
                        <td><strong>{{ $s->materiel->designation ?? '—' }}</strong></td>
                        <td>{{ $s->magasin->nom ?? '—' }}</td>
                        <td><span class="badge-au_rebut">{{ $s->quantite }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Aucun stock critique</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection