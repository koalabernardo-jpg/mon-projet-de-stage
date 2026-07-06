@extends('layouts.app')

@section('title', 'Modifier utilisateur')
@section('page-title', 'Modifier le compte')
@section('page-subtitle', $user->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Nom complet *</label>
                    <input type="text" name="name"
                           class="form-control-glass"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Email *</label>
                    <input type="email" name="email"
                           class="form-control-glass"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Rôle *</label>
                    <select name="role" class="form-control-glass" required>
                        <option value="dg"         {{ old('role', $user->role) == 'dg'         ? 'selected' : '' }}>DG</option>
                        <option value="admin"      {{ old('role', $user->role) == 'admin'      ? 'selected' : '' }}>Admin / CPM</option>
                        <option value="magasinier" {{ old('role', $user->role) == 'magasinier' ? 'selected' : '' }}>Magasinier</option>
                        <option value="agent"      {{ old('role', $user->role) == 'agent'      ? 'selected' : '' }}>Agent</option>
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
                            {{ old('agent_id', $user->agent_id) == $agent->id ? 'selected' : '' }}>
                            {{ $agent->prenom }} {{ $agent->nom }}
                            — {{ $agent->service_direction }}
                        </option>
                        @endforeach
                    </select>
                    @error('agent_id')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Séparateur mot de passe -->
                <div style="border-top:1px solid rgba(14,165,233,0.15);
                            margin:20px 0;padding-top:16px">
                    <div style="font-size:12px;color:#64748b;margin-bottom:14px">
                        <i class="bi bi-info-circle"></i>
                        Laisse vide pour ne pas changer le mot de passe
                    </div>

                    <div class="mb-3">
                        <label class="form-label-glass">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control-glass"
                               placeholder="Laisser vide = inchangé">
                        @error('password')
                            <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-glass">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation"
                               class="form-control-glass"
                               placeholder="Répéter le nouveau mot de passe">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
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