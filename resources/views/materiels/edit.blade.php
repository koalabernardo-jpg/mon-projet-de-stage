@extends('layouts.app')

@section('title', 'Modifier matériel')
@section('page-title', 'Modifier le matériel')
@section('page-subtitle', $materiel->designation)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('materiels.update', $materiel) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Code unique *</label>
                    <input type="text" name="code_unique"
                           class="form-control-glass"
                           value="{{ old('code_unique', $materiel->code_unique) }}"
                           required>
                    @error('code_unique')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Désignation *</label>
                    <input type="text" name="designation"
                           class="form-control-glass"
                           value="{{ old('designation', $materiel->designation) }}"
                           required>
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
                            {{ old('categorie_id', $materiel->categorie_id) == $cat->id ? 'selected' : '' }}>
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
                        @foreach(['disponible','affecte','en_panne','au_rebut'] as $s)
                        <option value="{{ $s }}"
                            {{ old('statut', $materiel->statut) == $s ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                        </option>
                        @endforeach
                    </select>
                    @error('statut')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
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