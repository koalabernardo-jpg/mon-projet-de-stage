@extends('layouts.app')

@section('title', 'Déclarer un rebut')
@section('page-title', 'Déclarer un rebut')
@section('page-subtitle', 'Soumettre un matériel irréparable au CPM')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">

            <!-- Avertissement -->
            <div class="alert-glass warning mb-4">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Cette action soumettra le matériel pour validation de déclassement par le CPM.
            </div>

            <form action="{{ route('rebuts.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Matériel concerné *</label>
                    <select name="materiel_id" class="form-control-glass" required>
                        <option value="">-- Choisir un matériel --</option>
                        @foreach($materiels as $materiel)
                        <option value="{{ $materiel->id }}"
                            {{ old('materiel_id') == $materiel->id ? 'selected' : '' }}>
                            [{{ $materiel->code_unique }}] {{ $materiel->designation }}
                            — {{ ucfirst(str_replace('_',' ', $materiel->statut)) }}
                        </option>
                        @endforeach
                    </select>
                    @error('materiel_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Motif du rebut *</label>
                    <input type="text" name="motif_rebut"
                           class="form-control-glass"
                           value="{{ old('motif_rebut') }}"
                           placeholder="Ex: Carte mère HS, irréparable"
                           required>
                    @error('motif_rebut')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Date de déclaration *</label>
                    <input type="date" name="date_mise_au_rebut"
                           class="form-control-glass"
                           value="{{ old('date_mise_au_rebut', date('Y-m-d')) }}"
                           required>
                    @error('date_mise_au_rebut')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-send"></i> Soumettre au CPM
                    </button>
                    <a href="{{ route('rebuts.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection