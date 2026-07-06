@extends('layouts.app')

@section('title', 'Modifier magasin')
@section('page-title', 'Modifier le magasin')
@section('page-subtitle', $magasin->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('magasins.update', $magasin) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Nom du magasin *</label>
                    <input type="text"
                           name="nom"
                           class="form-control-glass"
                           value="{{ old('nom', $magasin->nom) }}"
                           required>
                    @error('nom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Localisation</label>
                    <input type="text"
                           name="localisation"
                           class="form-control-glass"
                           value="{{ old('localisation', $magasin->localisation) }}">
                    @error('localisation')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                    <a href="{{ route('magasins.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection