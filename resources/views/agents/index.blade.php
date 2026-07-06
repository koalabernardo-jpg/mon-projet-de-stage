@extends('layouts.app')

@section('title', 'Agents')
@section('page-title', 'Agents')
@section('page-subtitle', 'Liste du personnel ANPTIC')

@section('topbar-actions')
    <a href="{{ route('agents.create') }}" class="btn-primary-glass">
        <i class="bi bi-plus-lg"></i> Nouvel agent
    </a>
@endsection

@section('content')
<div class="glass-card">

    <div class="mb-3">
        <input type="text" id="searchInput"
               class="form-control-glass"
               placeholder="🔍 Rechercher par nom ou service..."
               style="max-width:300px">
    </div>

    <table class="glass-table" id="agentTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Service / Direction</th>
                <th>Affectations</th>
                <th>Ajouté le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agents as $agent)
            <tr>
                <<td>{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:34px;height:34px;border-radius:50%;
                                    background:linear-gradient(135deg,#0ea5e9,#38bdf8);
                                    display:flex;align-items:center;justify-content:center;
                                    color:white;font-size:13px;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($agent->prenom, 0, 1)) }}{{ strtoupper(substr($agent->nom, 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $agent->prenom }} {{ $agent->nom }}</strong>
                        </div>
                    </div>
                </td>
                <td>{{ $agent->service_direction }}</td>
                <td>
                    <span class="badge-affecte">
                        {{ $agent->affectations_count }} équip.
                    </span>
                </td>
                <td>{{ $agent->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('agents.show', $agent) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('agents.edit', $agent) }}"
                           class="btn-glass btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('agents.destroy', $agent) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cet agent ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-glass btn-sm"
                                    style="color:#ef4444;border-color:#fecaca">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="bi bi-people" style="font-size:2rem;opacity:.3"></i>
                    <div class="mt-2">Aucun agent enregistré</div>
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
        document.querySelectorAll('#agentTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
</script>
@endpush