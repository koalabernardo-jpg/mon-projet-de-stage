@extends('layouts.app')

@section('title', 'Modifier permission')
@section('page-title', 'Modifier la permission')
@section('page-subtitle', $permission->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('permissions.update', $permission) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Nom technique *</label>
                    <input type="text" name="nom"
                           class="form-control-glass"
                           value="{{ old('nom', $permission->nom) }}" required>
                    @error('nom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Module *</label>
                    <input type="text" name="module"
                           class="form-control-glass"
                           value="{{ old('module', $permission->module) }}"
                           list="modules-list" required>
                    <datalist id="modules-list">
                        @foreach($modules as $m)
                        <option value="{{ $m }}">
                        @endforeach
                    </datalist>
                    @error('module')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Description</label>
                    <input type="text" name="description"
                           class="form-control-glass"
                           value="{{ old('description', $permission->description) }}">
                    @error('description')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                    <a href="{{ route('permissions.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection