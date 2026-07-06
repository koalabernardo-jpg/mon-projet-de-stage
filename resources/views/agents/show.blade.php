@extends('layouts.app')

@section('title', 'Détail agent')
@section('page-title', $agent->prenom . ' ' . $agent->nom)
@section('page-subtitle', $agent->service_direction)

@section('topbar-actions')
    <a href="{{ route('agents.edit', $agent) }}" class="btn-primary-glass">
        <i class="bi bi-pencil"></i> Modifier
    </a>
    <a href="{{ route('agents.index') }}" class="btn-glass">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="glass-card text-center">
            <div style="width:70px;height:70px;border-radius:50%;
                        background:linear-gradient(135deg,#0ea5e9,#38bdf8);
                        display:flex;align-items:center;justify-content:center;
                        color:white;font-size:26px;font-weight:700;
                        margin:0 auto 16px">
                {{ strtoupper(substr($agent->prenom,0,1)) }}{{ strtoupper(substr($agent->nom,0,1)) }}
            </div>
            <div style="font-size:18px;font-weight:700">
                {{ $agent->prenom }} {{ $agent->nom }}
            </div>
            <div style="color:#64748b;font-size:13px;margin-top:4px">
                {{ $agent->service_direction }}
            </div>
            <div style="margin-top:16px">
                <span class="badge-affecte">
                    {{ $agent->affectations->count() }} affectation(s)
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="glass-card">
            <h6 class="fw-bold mb-3">Historique des affectations</h6>
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Matériel</th>
                        <th>Date affectation</th>
                        <th>Date restitution</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agent->affectations as $a)
                    <tr>
                        <td>
                            <strong>{{ $a->materiel->designation ?? '—' }}</strong>
                            <div style="font-size:11px;color:#64748b">
                                {{ $a->materiel->code_unique ?? '' }}
                            </div>
                        </td>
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-muted text-center py-3">
                            Aucune affectation
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection