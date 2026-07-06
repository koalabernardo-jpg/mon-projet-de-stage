<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #f59e0b; padding-bottom: 14px; }
        .header h1 { font-size: 18px; margin: 0; color: #f59e0b; }
        .header p { font-size: 11px; color: #64748b; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f59e0b; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .entree { color: #22c55e; font-weight: bold; }
        .sortie { color: #ef4444; font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ANPTIC — Mouvements de Stock</h1>
        <p>SIGSAR — {{ now()->translatedFormat('F Y') }} — Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Magasin</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Motif</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mouvements as $i => $m)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $m->materiel->designation ?? '—' }}</td>
                <td>{{ $m->magasin->nom ?? '—' }}</td>
                <td class="{{ $m->type_mouvement === 'entree' ? 'entree' : 'sortie' }}">
                    {{ $m->type_mouvement === 'entree' ? 'Entrée' : 'Sortie' }}
                </td>
                <td>{{ $m->quantite }}</td>
                <td>{{ $m->motif ?? '—' }}</td>
                <td>{{ $m->date_mouvement->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIGSAR — Système Informatisé de Gestion des Stocks et des Affectations de Ressources — ANPTIC
    </div>
</body>
</html>