<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0ea5e9; padding-bottom: 14px; }
        .header h1 { font-size: 18px; margin: 0; color: #0ea5e9; }
        .header p { font-size: 11px; color: #64748b; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0ea5e9; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .alerte { color: #ef4444; font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ANPTIC — État du Stock</h1>
        <p>SIGSAR — Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Catégorie</th>
                <th>Magasin</th>
                <th>Quantité</th>
                <th>Seuil alerte</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stocks as $i => $stock)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $stock->materiel->designation ?? '—' }}</td>
                <td>{{ $stock->materiel->categorie->nom ?? '—' }}</td>
                <td>{{ $stock->magasin->nom ?? '—' }}</td>
                <td class="{{ $stock->enAlerte() ? 'alerte' : '' }}">{{ $stock->quantite }}</td>
                <td>{{ $stock->stock_alerte }}</td>
                <td>{{ $stock->enAlerte() ? 'CRITIQUE' : 'Normal' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIGSAR — Système Informatisé de Gestion des Stocks et des Affectations de Ressources — ANPTIC
    </div>
</body>
</html>