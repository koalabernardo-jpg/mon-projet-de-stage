@extends('layouts.app')

@section('title', 'Nouveau mouvement')
@section('page-title', 'Nouveau mouvement')
@section('page-subtitle', 'Enregistrer une entrée ou sortie de stock')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('mouvements.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Magasin *</label>
                    <select name="magasin_id" class="form-control-glass" required>
                        <option value="">-- Choisir un magasin --</option>
                        @foreach($magasins as $magasin)
                        <option value="{{ $magasin->id }}"
                            {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>
                            {{ $magasin->nom }}
                        </option>
                        @endforeach
                    </select>
                    @error('magasin_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Matériel *</label>
                    <select name="materiel_id" class="form-control-glass" required>
                        <option value="">-- Choisir un matériel --</option>
                        @foreach($materiels as $materiel)
                        <option value="{{ $materiel->id }}"
                            {{ old('materiel_id') == $materiel->id ? 'selected' : '' }}>
                            [{{ $materiel->code_unique }}] {{ $materiel->designation }}
                        </option>
                        @endforeach
                    </select>
                    @error('materiel_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Type de mouvement *</label>
                    <div class="d-flex gap-3 mt-1">
                        <label style="cursor:pointer;display:flex;align-items:center;gap:8px;
                               padding:10px 20px;border-radius:10px;border:2px solid;
                               border-color:{{ old('type_mouvement') == 'entree' ? '#22c55e' : 'rgba(14,165,233,0.2)' }};
                               background:{{ old('type_mouvement') == 'entree' ? 'rgba(34,197,94,0.08)' : 'rgba(255,255,255,0.5)' }}"
                               id="label-entree">
                            <input type="radio" name="type_mouvement" value="entree"
                                   {{ old('type_mouvement', 'entree') == 'entree' ? 'checked' : '' }}
                                   onchange="updateTypeStyle()"
                                   style="accent-color:#22c55e">
                            <span style="font-size:13px;font-weight:600;color:#16a34a">
                                <i class="bi bi-arrow-up-circle"></i> Entrée
                            </span>
                        </label>
                        <label style="cursor:pointer;display:flex;align-items:center;gap:8px;
                               padding:10px 20px;border-radius:10px;border:2px solid;
                               border-color:{{ old('type_mouvement') == 'sortie' ? '#ef4444' : 'rgba(14,165,233,0.2)' }};
                               background:{{ old('type_mouvement') == 'sortie' ? 'rgba(239,68,68,0.08)' : 'rgba(255,255,255,0.5)' }}"
                               id="label-sortie">
                            <input type="radio" name="type_mouvement" value="sortie"
                                   {{ old('type_mouvement') == 'sortie' ? 'checked' : '' }}
                                   onchange="updateTypeStyle()"
                                   style="accent-color:#ef4444">
                            <span style="font-size:13px;font-weight:600;color:#dc2626">
                                <i class="bi bi-arrow-down-circle"></i> Sortie
                            </span>
                        </label>
                    </div>
                    @error('type_mouvement')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Quantité *</label>
                    <input type="number" name="quantite"
                           class="form-control-glass"
                           value="{{ old('quantite', 1) }}"
                           min="1" required>
                    @error('quantite')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Motif</label>
                    <input type="text" name="motif"
                           class="form-control-glass"
                           value="{{ old('motif') }}"
                           placeholder="Ex: Approvisionnement mensuel">
                    @error('motif')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="{{ route('mouvements.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateTypeStyle() {
    const entree = document.querySelector('input[value="entree"]').checked;
    document.getElementById('label-entree').style.borderColor =
        entree ? '#22c55e' : 'rgba(14,165,233,0.2)';
    document.getElementById('label-entree').style.background =
        entree ? 'rgba(34,197,94,0.08)' : 'rgba(255,255,255,0.5)';
    document.getElementById('label-sortie').style.borderColor =
        !entree ? '#ef4444' : 'rgba(14,165,233,0.2)';
    document.getElementById('label-sortie').style.background =
        !entree ? 'rgba(239,68,68,0.08)' : 'rgba(255,255,255,0.5)';
}
</script>
@endpush