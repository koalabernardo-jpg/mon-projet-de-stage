@extends('layouts.app')

@section('title', 'Détail affectation')
@section('page-title', 'Détail de l\'affectation')
@section('page-subtitle', 'Affectation #' . $affectation->id)

@section('topbar-actions')
    <a href="{{ route('affectations.edit', $affectation) }}" class="btn-primary-glass">
        <i class="bi bi-pencil"></i> Modifier
    </a>
    <a href="{{ route('affectations.index') }}" class="btn-glass">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <table class="glass-table">
                <tr>
                    <td class="text-muted" style="width:40%">Matériel</td>
                    <td><strong>{{ $affectation->materiel->designation ?? '—' }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Code</td>
                    <td><code>{{ $affectation->materiel->code_unique ?? '—' }}</code></td>
                </tr>
                <tr>
                    <td class="text-muted">Agent</td>
                    <td>
                        <strong>
                            {{ $affectation->agent->prenom ?? '' }}
                            {{ $affectation->agent->nom ?? '—' }}
                        </strong>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Service</td>
                    <td>{{ $affectation->agent->service_direction ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Date affectation</td>
                    <td>{{ $affectation->date_affectation->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Date restitution prévue</td>
                    <td>
                        {{ $affectation->date_restitution_prevue
                           ? $affectation->date_restitution_prevue->format('d/m/Y')
                           : '—' }}
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Statut</td>
                    <td>
                        <span class="badge-{{ $affectation->statut }}">
                            {{ $affectation->statut === 'en_cours' ? 'En cours' : 'Restitué' }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection