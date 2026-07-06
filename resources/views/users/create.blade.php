@extends('layouts.app')

@section('title', 'Nouvel utilisateur')
@section('page-title', 'Nouvel utilisateur')
@section('page-subtitle', 'Créer un compte d\'accès au système')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-glass">Nom complet *</label>
                    <input type="text" name="name"
                           class="form-control-glass"
                           value="{{ old('name') }}"
                           placeholder="Ex: Konaté Oumarou" required>
                    @error('name')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Email *</label>
                    <input type="email" name="email"
                           class="form-control-glass"
                           value="{{ old('email') }}"
                           placeholder="Ex: konate@anptic.bf" required>
                    @error('email')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Rôle *</label>
                    <select name="role" class="form-control-glass" required>
                        <option value="">-- Choisir un rôle --</option>
                        <option value="dg"         {{ old('role') == 'dg'         ? 'selected' : '' }}>DG</option>
                        <option value="admin"      {{ old('role') == 'admin'      ? 'selected' : '' }}>Admin / CPM</option>
                        <option value="magasinier" {{ old('role') == 'magasinier' ? 'selected' : '' }}>Magasinier</option>
                        <option value="agent"      {{ old('role') == 'agent'      ? 'selected' : '' }}>Agent</option>
                    </select>
                    @error('role')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Agent lié</label>
                    <select name="agent_id" class="form-control-glass">
                        <option value="">-- Aucun agent --</option>
                        @foreach($agents as $agent)
                        <option value="{{ $agent->id }}"
                            {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                            {{ $agent->prenom }} {{ $agent->nom }}
                            — {{ $agent->service_direction }}
                        </option>
                        @endforeach
                    </select>
                    <div style="font-size:11px;color:#64748b;margin-top:4px">
                        Optionnel — uniquement pour les comptes de type Agent
                    </div>
                    @error('agent_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Mot de passe *</label>
                    <input type="password" name="password"
                           class="form-control-glass"
                           placeholder="Minimum 8 caractères" required>
                    @error('password')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation"
                           class="form-control-glass"
                           placeholder="Répéter le mot de passe" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Créer le compte
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection