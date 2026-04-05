<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            background: #ffffff;
            color: #1a1a2e;
            font-size: 12px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #0a0e1a, #1a2744);
            color: white;
            padding: 20px 30px;
            margin-bottom: 20px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #00ff88;
        }

        .header-info {
            text-align: right;
            font-size: 11px;
            color: #9ca3af;
        }

        .header-title {
            margin-top: 10px;
            font-size: 14px;
            color: #e2e8f0;
        }

        /* Stats */
        .stats {
            display: flex;
            gap: 15px;
            margin: 0 30px 20px 30px;
        }

        .stat-box {
            flex: 1;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }

        .stat-number {
            font-size: 22px;
            font-weight: bold;
            color: #00aa55;
        }

        .stat-label {
            font-size: 10px;
            color: #6b7280;
            margin-top: 3px;
        }

        /* Table */
        .table-container {
            margin: 0 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #0a0e1a;
            color: #00ff88;
        }

        th {
            padding: 10px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        td {
            padding: 9px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }

        /* Badges */
        .badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-haute    { background: #fee2e2; color: #dc2626; }
        .badge-moyenne  { background: #fef3c7; color: #d97706; }
        .badge-faible   { background: #dcfce7; color: #16a34a; }
        .badge-nouveau  { background: #dbeafe; color: #2563eb; }
        .badge-en_cours { background: #fef3c7; color: #d97706; }
        .badge-resolu   { background: #dcfce7; color: #16a34a; }

        /* Footer */
        .footer {
            margin-top: 25px;
            padding: 15px 30px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #9ca3af;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <div class="logo">🛡️ PhishTrack</div>
            <div class="header-info">
                <div>Généré le : {{ now()->format('d/m/Y à H:i') }}</div>
                <div>Utilisateur : {{ auth()->user()->name }}</div>
            </div>
        </div>
        <div class="header-title">Rapport des incidents de sécurité</div>
    </div>

    {{-- Statistiques --}}
    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">{{ $incidents->count() }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color:#2563eb;">
                {{ $incidents->where('statut','nouveau')->count() }}
            </div>
            <div class="stat-label">Nouveaux</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color:#d97706;">
                {{ $incidents->where('statut','en_cours')->count() }}
            </div>
            <div class="stat-label">En cours</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color:#00aa55;">
                {{ $incidents->where('statut','resolu')->count() }}
            </div>
            <div class="stat-label">Résolus</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color:#dc2626;">
                {{ $incidents->where('priorite','haute')->count() }}
            </div>
            <div class="stat-label">Haute priorité</div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="table-container">
        @if($incidents->isEmpty())
            <div class="no-data">Aucun incident à afficher.</div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>URL Suspecte</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incidents as $i => $incident)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $incident->titre }}</strong></td>
                    <td>{{ $incident->type }}</td>
                    <td>{{ $incident->categorie->nom ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $incident->priorite }}">
                            {{ ucfirst($incident->priorite) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $incident->statut }}">
                            {{ ucfirst(str_replace('_', ' ', $incident->statut)) }}
                        </span>
                    </td>
                    <td>{{ $incident->url_suspecte ?? '—' }}</td>
                    <td>{{ $incident->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Footer --}}
    <div class="footer">
        <span>PhishTrack — Système de gestion des incidents de sécurité</span>
        <span>ENSA Agadir — {{ now()->year }}</span>
    </div>

</body>
</html>