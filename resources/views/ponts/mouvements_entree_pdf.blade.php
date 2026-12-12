<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mouvements de stock (Entrées) — {{ $pont['nom_pont'] ?? '' }}</title>
    <style>
        @page { margin: 12mm 12mm; size: A4 landscape; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #222;
            line-height: 1.35;
        }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .header-table td { vertical-align: middle; border: none; padding: 0; }
        .logo-cell { width: 90px; }
        .logo { max-width: 80px; max-height: 80px; }
        .company-name {
            color: #006400;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .company-subtitle { color: #228B22; font-size: 9px; font-style: italic; margin-top: 3px; }
        .doc-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 12px;
            letter-spacing: 0.4px;
        }
        .info-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #333;
        }
        .info-box td {
            border: 1px solid #333;
            padding: 6px 10px;
            vertical-align: middle;
        }
        .info-box-header {
            background: #1e3a6e;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            text-align: center;
            padding: 7px 10px !important;
        }
        .info-label {
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
            color: #333;
            background: #f9f9f9;
            width: 18%;
        }
        .info-value { font-size: 10px; width: 32%; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td {
            border: 1px solid #333;
            padding: 5px 6px;
            font-size: 8.5px;
        }
        table.data thead th {
            background: #d6eaf8;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
            text-transform: uppercase;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td {
            background: #d6eaf8;
            font-weight: bold;
        }
        .footer {
            margin-top: 18px;
            font-size: 8px;
            color: #666;
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if(!empty($logoPath) && file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo" class="logo">
                @endif
            </td>
            <td style="text-align:center;">
                <div class="company-name">PGF</div>
                <div class="company-subtitle">Plateforme de Gestion des Fournisseurs</div>
            </td>
            <td style="width:90px;"></td>
        </tr>
    </table>

    <div class="doc-title">
      @if(!empty($individuel))
        Mouvement de stock — Entrée individuelle
      @else
        Mouvements de stock — Entrées
      @endif
    </div>

    <table class="info-box">
        <tr>
            <td colspan="4" class="info-box-header">Informations du pont</td>
        </tr>
        <tr>
            <td class="info-label">Pont</td>
            <td class="info-value"><strong>{{ $pont['nom_pont'] ?? '—' }}</strong></td>
            <td class="info-label">Code</td>
            <td class="info-value">{{ $pont['code_pont'] ?? '—' }}</td>
        </tr>
        <tr>
            <td class="info-label">Gérant</td>
            <td class="info-value">{{ $pont['gerant'] ?? '—' }}</td>
            <td class="info-label">Date impression</td>
            <td class="info-value">{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="info-label">Nb mouvements</td>
            <td class="info-value">{{ $mouvements->count() }}</td>
            <td class="info-label">Poids net total</td>
            <td class="info-value"><strong>{{ number_format((float) $totalQuantite, 0, ',', ' ') }} kg</strong></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Code</th>
                <th>Date</th>
                <th>Type</th>
                <th>Produit</th>
                <th>Parc</th>
                <th>N° Ticket</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Contact</th>
                <th>Statut</th>
                <th>Poids net (kg)</th>
                <th>Montant</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mouvements as $m)
                @php
                    $dateMvt = $m->date ? \Carbon\Carbon::parse($m->date)->format('d/m/Y') : '—';
                @endphp
                <tr>
                    <td>{{ $m->code ?? '—' }}</td>
                    <td class="text-center">{{ $dateMvt }}</td>
                    <td>{{ $m->label_type ?? '—' }}</td>
                    <td>{{ $m->produit ?? '—' }}</td>
                    <td>{{ $m->parc ?? '—' }}</td>
                    <td>{{ $m->numero_ticket ?: '—' }}</td>
                    <td>{{ $m->nom ?: '—' }}</td>
                    <td>{{ $m->prenom ?: '—' }}</td>
                    <td>{{ $m->contact ?: '—' }}</td>
                    <td class="text-center">{{ ($m->statut ?? '') === 'ouvert' ? 'Ouvert' : 'Fermé' }}</td>
                    <td class="text-right">{{ number_format((float) $m->quantite, 0, ',', ' ') }}</td>
                    <td class="text-right">
                        @if((float) ($m->montant_total ?? 0) > 0)
                            {{ number_format((float) $m->montant_total, 0, ',', ' ') }} F
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">Aucun mouvement de stock</td>
                </tr>
            @endforelse
            @if($mouvements->isNotEmpty())
                <tr class="total-row">
                    <td colspan="10" class="text-right">Total</td>
                    <td class="text-right">{{ number_format((float) $totalQuantite, 0, ',', ' ') }}</td>
                    <td class="text-right">
                        @if((float) $totalMontant > 0)
                            {{ number_format((float) $totalMontant, 0, ',', ' ') }} F
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">Document généré par PGF — {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
