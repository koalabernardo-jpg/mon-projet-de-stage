@extends('layouts.app')

@section('title', 'Modifier agent')
@section('page-title', 'Modifier l\'agent')
@section('page-subtitle', $agent->prenom . ' ' . $agent->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('agents.update', $agent) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Prénom *</label>
                    <input type="text" name="prenom"
                           class="form-control-glass"
                           value="{{ old('prenom', $agent->prenom) }}"
                           required>
                    @error('prenom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Nom *</label>
                    <input type="text" name="nom"
                           class="form-control-glass"
                           value="{{ old('nom', $agent->nom) }}"
                           required>
                    @error('nom')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Service / Direction *</label>
                    <select name="service_direction" class="form-control-glass" required>
                        @foreach([
                            'Direction Générale',
                            'Direction des Systèmes d\'Info.',
                            'Service Réseau',
                            'Service Comptabilité',
                            'Service Logistique',
                            'Service Ressources Humaines',
                            'Service Juridique',
                            'Autre'
                        ] as $service)
                        <option value="{{ $service }}"
                            {{ old('service_direction', $agent->service_direction) == $service ? 'selected' : '' }}>
                            {{ $service }}
                        </option>
                        @endforeach
                    </select>
                    @error('service_direction')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                    <a href="{{ route('agents.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection