@extends('layouts.app')

@section('title', 'Nouveau stock')
@section('page-title', 'Nouveau stock')
@section('page-subtitle', 'Initialiser un stock dans un magasin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('stocks.store') }}" method="POST">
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
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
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
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Quantité initiale *</label>
                    <input type="number" name="quantite"
                           class="form-control-glass"
                           value="{{ old('quantite', 0) }}"
                           min="0" required>
                    @error('quantite')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Seuil d'alerte *</label>
                    <input type="number" name="stock_alerte"
                           class="form-control-glass"
                           value="{{ old('stock_alerte', 5) }}"
                           min="1" required>
                    <div style="font-size:11px;color:#64748b;margin-top:4px">
                        Une alerte sera déclenchée quand le stock atteint ce seuil.
                    </div>
                    @error('stock_alerte')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="{{ route('stocks.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection