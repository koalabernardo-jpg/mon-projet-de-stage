<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #22c55e; padding-bottom: 14px; }
        .header h1 { font-size: 18px; margin: 0; color: #22c55e; }
        .header p { font-size: 11px; color: #64748b; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #22c55e; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ANPTIC — Affectations Actives</h1>
        <p>SIGSAR — Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matériel</th>
                <th>Agent</th>
                <th>Service</th>
                <th>Date affectation</th>
                <th>Restitution prévue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($affectations as $i => $a)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $a->materiel->designation ?? '—' }}</td>
                <td>{{ $a->agent->prenom ?? '' }} {{ $a->agent->nom ?? '—' }}</td>
                <td>{{ $a->agent->service_direction ?? '—' }}</td>
                <td>{{ $a->date_affectation->format('d/m/Y') }}</td>
                <td>{{ $a->date_restitution_prevue?->format('d/m/Y') ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIGSAR — Système Informatisé de Gestion des Stocks et des Affectations de Ressources — ANPTIC
    </div>
</body>
</html>