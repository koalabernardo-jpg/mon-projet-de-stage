@extends('layouts.app')

@section('title', 'Modifier stock')
@section('page-title', 'Modifier le stock')
@section('page-subtitle', $stock->materiel->designation ?? '')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card">

            <!-- Infos non modifiables -->
            <div style="background:rgba(14,165,233,0.05);border:1px solid rgba(14,165,233,0.15);
                        border-radius:10px;padding:12px 16px;margin-bottom:20px">
                <div style="font-size:12px;color:#64748b;margin-bottom:4px">Matériel</div>
                <div style="font-weight:600">{{ $stock->materiel->designation ?? '—' }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:8px;margin-bottom:4px">Magasin</div>
                <div style="font-weight:600">{{ $stock->magasin->nom ?? '—' }}</div>
            </div>

            <form action="{{ route('stocks.update', $stock) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label-glass">Quantité *</label>
                    <input type="number" name="quantite"
                           class="form-control-glass"
                           value="{{ old('quantite', $stock->quantite) }}"
                           min="0" required>
                    @error('quantite')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Seuil d'alerte *</label>
                    <input type="number" name="stock_alerte"
                           class="form-control-glass"
                           value="{{ old('stock_alerte', $stock->stock_alerte) }}"
                           min="1" required>
                    @error('stock_alerte')
                        <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-glass">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                    <a href="{{ route('stocks.index') }}" class="btn-glass">
                        <i class="bi bi-x"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection