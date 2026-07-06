@extends('layouts.app')

@section('title', 'Modifier affectation')
@section('page-title', 'Modifier l\'affectation')
@section('page-subtitle', $affectation->materiel->designation ?? '')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">

            <!-- Infos fixes -->
            <div style="background:rgba(14,165,233,0.05);border:1px solid
                        rgba(14,165,233,0.15);border-radius:10px;
                        padding:12px 16px;margin-bottom:20px">
                <div style="font-size:12px;color:#64748b;margin-bottom:4px">Matériel</div>
                <div style="font-weight:600">
                    {{ $affectation->materiel->designation ?? '—' }}
                    <code style="font-size:11px;margin-left:6px">
                        {{ $affectation->materiel->code_unique ?? '' }}
                    </code>
                </div>
                <div style="font-size:12px;color:#64748b;margin-top:8px;margin-bottom:4px">
                    Agent
                </div>
                <div style="font-weight:600">
                    {{ $affectation->agent->prenom ?? '' }}
                    {{ $affectation->agent->nom ?? '—' }}
                </div>
            </div>

            <form action="{{ route('affectations.update', $affectation) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Date d'affectation *</label>
                    <input type="date" name="date_affectation"
                           class="form-control-glass"
                           value="{{ old('date_affectation', $affectation->date_affectation->format('Y-m-d')) }}"
                           required>
                    @error('date_affectation')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Date de restitution prévue</label>
                    <input type="date" name="date_restitution_prevue"
                           class="form-control-glass"
                           value="{{ old('date_restitution_prevue', $affectation->date_restitution_prevue?->format('Y-m-d')) }}">
                    @error('date_restitution_prevue')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Statut *</label>
                    <select name="statut" class="form-control-glass" required>
                        <option value="en_cours"
                            {{ old('statut', $affectation->statut) == 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="restitue"
                            {{ old('statut', $affectation->statut) == 'restitue' ? 'selected' : '' }}>
                            Restitué
                        </option>
                    </select>
                    @error('statut')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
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