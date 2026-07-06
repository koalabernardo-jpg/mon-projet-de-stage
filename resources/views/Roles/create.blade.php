@extends('layouts.app')

@section('title', 'Nouveau rôle')
@section('page-title', 'Nouveau rôle')
@section('page-subtitle', 'Définir un niveau d\'accès')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-glass">Nom du rôle *</label>
                        <input type="text" name="nom"
                               class="form-control-glass"
                               value="{{ old('nom') }}"
                               placeholder="Ex: Superviseur" required>
                        @error('nom')
                            <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-glass">Couleur</label>
                        <div style="display:flex;gap:8px;align-items:center">
                            <input type="color" name="couleur"
                                   value="{{ old('couleur', '#0ea5e9') }}"
                                   style="width:44px;height:38px;border:1px solid rgba(14,165,233,0.2);
                                          border-radius:10px;cursor:pointer;padding:2px">
                            <span style="font-size:12px;color:#64748b">Couleur du badge</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label-glass">Description</label>
                        <input type="text" name="description"
                               class="form-control-glass"
                               value="{{ old('description') }}"
                               placeholder="Ex: Superviseur des opérations de stock">
                    </div>
                </div>

                <!-- Permissions par module -->
                <div style="border-top:1px solid rgba(14,165,233,0.15);padding-top:20px;margin-bottom:20px">
                    <div style="font-weight:700;font-size:14px;margin-bottom:16px;color:#1e3a5f">
                        <i class="bi bi-key me-2" style="color:#0ea5e9"></i>
                        Permissions associées
                    </div>

                    @foreach($permissions as $module => $perms)
                    <div style="margin-bottom:16px">
                        <div style="font-size:11px;font-weight:700;color:#0ea5e9;
                                    text-transform:uppercase;letter-spacing:0.08em;
                                    margin-bottom:8px;display:flex;align-items:center;gap:8px">
                            <span>{{ $module }}</span>
                            <button type="button"
                                    onclick="toggleModule('{{ Str::slug($module) }}')"
                                    style="font-size:10px;background:rgba(14,165,233,0.1);
                                           color:#0ea5e9;border:none;border-radius:6px;
                                           padding:2px 8px;cursor:pointer">
                                Tout cocher
                            </button>
                        </div>
                        <div class="module-{{ Str::slug($module) }}"
                             style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px">
                            @foreach($perms as $perm)
                            <label style="display:flex;align-items:center;gap:8px;
                                          padding:8px 12px;border-radius:8px;cursor:pointer;
                                          background:rgba(255,255,255,0.5);
                                          border:1px solid rgba(14,165,233,0.1);
                                          transition:all 0.2s"
                                   onmouseover="this.style.background='rgba(14,165,233,0.08)'"
                                   onmouseout="this.style.background='rgba(255,255,255,0.5)'">
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $perm->id }}"
                                       {{ in_array($perm->id, old('permissions', [])) ? 'checked' : '' }}
                                       class="perm-{{ Str::slug($module) }}"
                                       style="accent-color:#0ea5e9;width:15px;height:15px">
                                <div>
                                    <div style="font-size:12.5px;font-weight:500">{{ $perm->description }}</div>
                                    <div style="font-size:10px;color:#94a3b8">{{ $perm->nom }}</div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Créer le rôle
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleModule(module) {
    const checkboxes = document.querySelectorAll('.perm-' + module);
    const allChecked = [...checkboxes].every(cb => cb.checked);
    checkboxes.forEach(cb => cb.checked = !allChecked);
}
</script>
@endpush