@extends('layouts.app')

@section('title', 'Détail matériel')
@section('page-title', $materiel->designation)
@section('page-subtitle', 'Code : ' . $materiel->code_unique)

@section('topbar-actions')
    <a href="{{ route('materiels.edit', $materiel) }}" class="btn-primary-glass">
        <i class="bi bi-pencil"></i> Modifier
    </a>
    <a href="{{ route('materiels.index') }}" class="btn-glass">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
@endsection

@section('content')
<div class="row g-3">

    <!-- Infos générales -->
    <div class="col-md-4">
        <div class="glass-card h-100">
            <h6 class="fw-bold mb-3">Informations générales</h6>
            <table class="glass-table">
                <tr>
                    <td class="text-muted" style="width:40%">Code</td>
                    <td><code>{{ $materiel->code_unique }}</code></td>
                </tr>
                <tr>
                    <td class="text-muted">Désignation</td>
                    <td><strong>{{ $materiel->designation }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Catégorie</td>
                    <td>{{ $materiel->categorie }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Statut</td>
                    <td>
                        <span class="badge-{{ $materiel->statut }}">
                            {{ ucfirst(str_replace('_', ' ', $materiel->statut)) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Ajouté le</td>
                    <td>{{ $materiel->created_at->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Historique affectations -->
    <div class="col-md-8">
        <div class="glass-card mb-3">
            <h6 class="fw-bold mb-3">Historique des affectations</h6>
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Agent</th>
                        <th>Date affectation</th>
                        <th>Date restitution</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materiel->affectations as $a)
                    <tr>
                        <td>{{ $a->agent->prenom ?? '' }} {{ $a->agent->nom ?? '—' }}</td>
                        <td>{{ $a->date_affectation->format('d/m/Y') }}</td>
                        <td>{{ $a->date_restitution_prevue?->format('d/m/Y') ?? '—' }}</td>
                        <td><span class="badge-{{ $a->statut }}">{{ ucfirst($a->statut) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted text-center py-3">Aucune affectation</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Historique mouvements -->
        <div class="glass-card">
            <h6 class="fw-bold mb-3">Historique des mouvements</h6>
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Magasin</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Motif</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materiel->mouvements as $m)
                    <tr>
                        <td>{{ $m->magasin->nom ?? '—' }}</td>
                        <td>
                            @if($m->type_mouvement === 'entree')
                                <span class="badge-disponible">↑ Entrée</span>
                            @else
                                <span class="badge-en_panne">↓ Sortie</span>
                            @endif
                        </td>
                        <td>{{ $m->quantite }}</td>
                        <td>{{ $m->motif ?? '—' }}</td>
                        <td>{{ $m->date_mouvement->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted text-center py-3">Aucun mouvement</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection