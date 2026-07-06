@extends('layouts.app')

@section('title', 'Rapports')
@section('page-title', 'Rapports & Éditions des états')
@section('page-subtitle', 'Génération de documents PDF')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#0ea5e9">
            <div class="kpi-label">Matériels</div>
            <div class="kpi-value">{{ $stats['total_materiels'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#22c55e">
            <div class="kpi-label">Lignes de stock</div>
            <div class="kpi-value">{{ $stats['total_stocks'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#f59e0b">
            <div class="kpi-label">Affectations actives</div>
            <div class="kpi-value">{{ $stats['affectations_actives'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:#ef4444">
            <div class="kpi-label">Rebuts en attente</div>
            <div class="kpi-value">{{ $stats['rebuts_en_attente'] }}</div>
        </div>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-6">
        <div class="glass-card h-100">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px">
                <div style="width:44px; height:44px; border-radius:12px;
                            background:rgba(14,165,233,0.12); display:flex;
                            align-items:center; justify-content:center;
                            color:#0ea5e9; font-size:20px">
                    <i class="bi bi-archive"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:15px">État du stock</div>
                    <div style="font-size:12px; color:#64748b">Tous magasins confondus</div>
                </div>
            </div>
            <p style="font-size:13px; color:#64748b; margin-bottom:16px">
                Liste complète des quantités disponibles par matériel et par magasin,
                avec mise en évidence des stocks critiques.
            </p>
            <a href="{{ route('rapports.etat-stock') }}" target="_blank"
               class="btn-primary-glass">
                <i class="bi bi-file-earmark-pdf"></i> Générer le PDF
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card h-100">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px">
                <div style="width:44px; height:44px; border-radius:12px;
                            background:rgba(34,197,94,0.12); display:flex;
                            align-items:center; justify-content:center;
                            color:#22c55e; font-size:20px">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:15px">Affectations actives</div>
                    <div style="font-size:12px; color:#64748b">Matériels actuellement attribués</div>
                </div>
            </div>
            <p style="font-size:13px; color:#64748b; margin-bottom:16px">
                Liste des matériels actuellement affectés aux agents avec
                leurs dates d'affectation et de restitution prévue.
            </p>
            <a href="{{ route('rapports.affectations') }}" target="_blank"
               class="btn-primary-glass">
                <i class="bi bi-file-earmark-pdf"></i> Générer le PDF
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card h-100">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px">
                <div style="width:44px; height:44px; border-radius:12px;
                            background:rgba(239,68,68,0.12); display:flex;
                            align-items:center; justify-content:center;
                            color:#ef4444; font-size:20px">
                    <i class="bi bi-trash"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:15px">Historique des rebuts</div>
                    <div style="font-size:12px; color:#64748b">Tous les déclassements</div>
                </div>
            </div>
            <p style="font-size:13px; color:#64748b; margin-bottom:16px">
                Liste complète des matériels déclarés au rebut, validés ou en attente,
                avec motifs et dates.
            </p>
            <a href="{{ route('rapports.rebuts') }}" target="_blank"
               class="btn-primary-glass">
                <i class="bi bi-file-earmark-pdf"></i> Générer le PDF
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card h-100">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px">
                <div style="width:44px; height:44px; border-radius:12px;
                            background:rgba(245,158,11,0.12); display:flex;
                            align-items:center; justify-content:center;
                            color:#f59e0b; font-size:20px">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:15px">Mouvements du mois</div>
                    <div style="font-size:12px; color:#64748b">{{ now()->translatedFormat('F Y') }}</div>
                </div>
            </div>
            <p style="font-size:13px; color:#64748b; margin-bottom:16px">
                Toutes les entrées et sorties de stock enregistrées
                durant le mois en cours.
            </p>
            <a href="{{ route('rapports.mouvements') }}" target="_blank"
               class="btn-primary-glass">
                <i class="bi bi-file-earmark-pdf"></i> Générer le PDF
            </a>
        </div>
    </div>

</div>
@endsection