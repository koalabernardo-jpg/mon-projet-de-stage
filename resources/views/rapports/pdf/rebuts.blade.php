<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #ef4444; padding-bottom: 14px; }
        .header h1 { font-size: 18px; margin: 0; color: #ef4444; }
        .header p { font-size: 11px; color: #64748b; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #ef4444; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ANPTIC — Historique des Rebuts</h1>
        <p>SIGSAR — Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Motif</th>
                <th>Date déclaration</th>
                <th>Validé par</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rebuts as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->materiel->designation ?? '—' }}</td>
                <td>{{ $r->motif_rebut }}</td>
                <td>{{ $r->date_mise_au_rebut->format('d/m/Y') }}</td>
                <td>{{ $r->valide_par ?? '—' }}</td>
                <td>{{ $r->valide_par ? 'Validé' : 'En attente' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIGSAR — Système Informatisé de Gestion des Stocks et des Affectations de Ressources — ANPTIC
    </div>
</body>
</html>