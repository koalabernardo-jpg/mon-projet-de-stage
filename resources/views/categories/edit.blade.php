@extends('layouts.app')

@section('title', 'Modifier catégorie')
@section('page-title', 'Modifier la catégorie')
@section('page-subtitle', $categorie->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
       <form action="{{ route('categories.update', ['categorie' => $categorie->id]) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Nom de la catégorie *</label>
                    <input type="text" name="nom"
                           class="form-control-glass"
                           value="{{ old('nom', $categorie->nom) }}"
                           required>
                    @error('nom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Description</label>
                    <input type="text" name="description"
                           class="form-control-glass"
                           value="{{ old('description', $categorie->description) }}">
                    @error('description')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection