@extends('layouts.app')

@section('title', 'Nouveau matériel')
@section('page-title', 'Nouveau matériel')
@section('page-subtitle', 'Ajouter un équipement')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('materiels.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Code unique *</label>
                    <input type="text" name="code_unique"
                           class="form-control-glass"
                           value="{{ old('code_unique') }}"
                           placeholder="Ex: LT-0001" required>
                    @error('code_unique')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Désignation *</label>
                    <input type="text" name="designation"
                           class="form-control-glass"
                           value="{{ old('designation') }}"
                           placeholder="Ex: Laptop Dell Latitude" required>
                    @error('designation')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Catégorie *</label>
                    <select name="categorie_id" class="form-control-glass" required>
                        <option value="">-- Choisir une catégorie --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Statut *</label>
                    <select name="statut" class="form-control-glass" required>
                        <option value="disponible" {{ old('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="affecte"    {{ old('statut') == 'affecte'    ? 'selected' : '' }}>Affecté</option>
                        <option value="en_panne"   {{ old('statut') == 'en_panne'   ? 'selected' : '' }}>En panne</option>
                        <option value="au_rebut"   {{ old('statut') == 'au_rebut'   ? 'selected' : '' }}>Au rebut</option>
                    </select>
                    @error('statut')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="{{ route('materiels.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection