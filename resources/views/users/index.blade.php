@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')
@section('page-subtitle', 'Comptes et rôles du système')

@section('topbar-actions')
    <a href="{{ route('users.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvel utilisateur
    </a>
@endsection

@section('content')

<!-- Stats par rôle -->
<div class="row g-3 mb-4">
    @php
        $roles = ['dg' => ['label'=>'DG','color'=>'#7c3aed','icon'=>'bi-shield-star'],
                  'admin' => ['label'=>'Admin','color'=>'#0ea5e9','icon'=>'bi-shield-check'],
                  'magasinier' => ['label'=>'Magasinier','color'=>'#22c55e','icon'=>'bi-archive'],
                  'agent' => ['label'=>'Agent','color'=>'#f59e0b','icon'=>'bi-person']];
    @endphp
    @foreach($roles as $role => $info)
    <div class="col-md-3">
        <div class="kpi-card" style="--kpi-color:{{ $info['color'] }}">
            <div class="d-flex justify-content-between align-items-start">
                <div class="kpi-label">{{ $info['label'] }}</div>
                <div class="kpi-icon"><i class="bi {{ $info['icon'] }}" style="color:{{ $info['color'] }}"></i></div>
            </div>
            <div class="kpi-value" style="color:{{ $info['color'] }}">
                {{ $users->where('role', $role)->count() }}
            </div>
            <div class="kpi-trend">compte(s)</div>
        </div>
    </div>
    @endforeach
</div>

<div class="glass-card">

    <div class="mb-3">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher un utilisateur..."
               style="max-width:300px">
    </div>

    <table class="glass-table" id="userTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Rôle actuel</th>
                <th>Changer le rôle</th>
                <th>Agent lié</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:34px;height:34px;border-radius:50%;
                                    background:linear-gradient(135deg,#0ea5e9,#38bdf8);
                                    display:flex;align-items:center;justify-content:center;
                                    color:white;font-size:13px;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id === auth()->id())
                                <span style="font-size:10px;background:rgba(14,165,233,0.15);
                                             color:#0ea5e9;padding:1px 6px;border-radius:10px;
                                             margin-left:4px">Vous</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td>
                    @php
                        $colors = ['dg'=>'#7c3aed','admin'=>'#0ea5e9','magasinier'=>'#22c55e','agent'=>'#f59e0b'];
                        $color  = $colors[$user->role] ?? '#64748b';
                    @endphp
                    <span style="background:{{ $color }}22;color:{{ $color }};
                                 padding:3px 10px;border-radius:20px;
                                 font-size:11px;font-weight:600">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.role', $user) }}" method="POST"
                          style="display:flex;gap:6px;align-items:center">
                        @csrf
                        <select name="role" class="form-control-glass"
                                style="padding:5px 10px;font-size:12px;max-width:130px">
                            @foreach(['dg','admin','magasinier','agent'] as $r)
                            <option value="{{ $r }}" {{ $user->role == $r ? 'selected' : '' }}>
                                {{ ucfirst($r) }}
                            </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-primary-glass"
                                style="padding:5px 10px;font-size:12px">
                            <i class="bi bi-check"></i>
                        </button>
                    </form>
                    @else
                        <span style="font-size:12px;color:#94a3b8">—</span>
                    @endif
                </td>
                <td>{{ $user->agent?->prenom }} {{ $user->agent?->nom ?? '—' }}</td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('users.edit', $user) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce compte ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-glass btn-sm"
                                    style="color:#ef4444;border-color:#fecaca">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    <i class="bi bi-people" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun utilisateur</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('#userTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
</script>
@endpush