@extends('layouts.app')

@section('title', 'Nouvelle catégorie')
@section('page-title', 'Nouvelle catégorie')
@section('page-subtitle', 'Ajouter un type de matériel')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Nom de la catégorie *</label>
                    <input type="text" name="nom"
                           class="form-control-glass"
                           value="{{ old('nom') }}"
                           placeholder="Ex: Informatique"
                           required>
                    @error('nom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Description</label>
                    <input type="text" name="description"
                           class="form-control-glass"
                           value="{{ old('description') }}"
                           placeholder="Ex: Ordinateurs, laptops, tablettes">
                    @error('description')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Enregistrer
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