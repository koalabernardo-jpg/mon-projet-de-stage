@extends('layouts.app')

@section('title', 'Détail mouvement')
@section('page-title', 'Détail du mouvement')
@section('page-subtitle', 'Mouvement #' . $mouvement->id)

@section('topbar-actions')
    <a href="{{ route('mouvements.index') }}" class="btn-glass">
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
                    <td><strong>{{ $mouvement->materiel->designation ?? '—' }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Code matériel</td>
                    <td><code>{{ $mouvement->materiel->code_unique ?? '—' }}</code></td>
                </tr>
                <tr>
                    <td class="text-muted">Magasin</td>
                    <td>{{ $mouvement->magasin->nom ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Type</td>
                    <td>
                        @if($mouvement->type_mouvement === 'entree')
                            <span class="badge-disponible">↑ Entrée</span>
                        @else
                            <span class="badge-au_rebut">↓ Sortie</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Quantité</td>
                    <td><strong>{{ $mouvement->quantite }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Motif</td>
                    <td>{{ $mouvement->motif ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Date</td>
                    <td>{{ $mouvement->date_mouvement->format('d/m/Y à H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection