@extends('layouts.app')

@section('title', 'Détail rebut')
@section('page-title', 'Détail du rebut')
@section('page-subtitle', 'Fiche #' . $rebut->id)

@section('topbar-actions')
    @if(!$rebut->valide_par)
        <form action="{{ route('rebuts.valider', $rebut) }}" method="POST">
            @csrf
            <button type="submit" class="btn-primary-glass"
                    onclick="return confirm('Valider le déclassement ?')">
                <i class="bi bi-check-lg"></i> Valider le déclassement
            </button>
        </form>
    @endif
    <a href="{{ route('rebuts.index') }}" class="btn-glass">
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
                    <td><strong>{{ $rebut->materiel->designation ?? '—' }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Code</td>
                    <td><code>{{ $rebut->materiel->code_unique ?? '—' }}</code></td>
                </tr>
                <tr>
                    <td class="text-muted">Catégorie</td>
                    <td>{{ $rebut->materiel->categorie ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Motif du rebut</td>
                    <td>{{ $rebut->motif_rebut }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Date déclaration</td>
                    <td>{{ $rebut->date_mise_au_rebut->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Validé par</td>
                    <td>
                        @if($rebut->valide_par)
                            <span class="badge-disponible">
                                <i class="bi bi-check-circle"></i>
                                {{ $rebut->valide_par }}
                            </span>
                        @else
                            <span class="badge-en_panne">
                                <i class="bi bi-clock"></i> En attente CPM
                            </span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Statut matériel</td>
                    <td>
                        <span class="badge-{{ $rebut->materiel->statut ?? 'en_panne' }}">
                            {{ ucfirst(str_replace('_',' ', $rebut->materiel->statut ?? '—')) }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection