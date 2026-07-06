@extends('layouts.app')

@section('title', 'Nouvelle affectation')
@section('page-title', 'Nouvelle affectation')
@section('page-subtitle', 'Attribuer un équipement à un agent')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('affectations.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Matériel disponible *</label>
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
                    <label class="form-label-glass">Agent *</label>
                    <select name="agent_id" class="form-control-glass" required>
                        <option value="">-- Choisir un agent --</option>
                        @foreach($agents as $agent)
                        <option value="{{ $agent->id }}"
                            {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                            {{ $agent->prenom }} {{ $agent->nom }}
                            — {{ $agent->service_direction }}
                        </option>
                        @endforeach
                    </select>
                    @error('agent_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Date d'affectation *</label>
                    <input type="date" name="date_affectation"
                           class="form-control-glass"
                           value="{{ old('date_affectation', date('Y-m-d')) }}"
                           required>
                    @error('date_affectation')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Date de restitution prévue</label>
                    <input type="date" name="date_restitution_prevue"
                           class="form-control-glass"
                           value="{{ old('date_restitution_prevue') }}">
                    @error('date_restitution_prevue')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="{{ route('affectations.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection