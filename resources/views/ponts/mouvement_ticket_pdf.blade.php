<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de pesage — {{ $m->numero_ticket ?: ($m->code ?? '') }}</title>
    <style>
        @page { margin: 6mm 8mm; size: A4 portrait; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            color: #1a1a1a;
            line-height: 1.25;
        }

        .page-wrap { width: 100%; }

        .recu {
            border: 2px solid #1b5e20;
            padding: 7px 9px 6px;
            height: 88mm;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .cut {
            text-align: center;
            color: #9e9e9e;
            font-size: 8px;
            letter-spacing: 1px;
            padding: 2.5mm 0;
            border-bottom: 1px dashed #9e9e9e;
            margin-bottom: 2.5mm;
        }
        .cut-last { display: none; }

        .hdr { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .hdr td { vertical-align: middle; border: none; padding: 0; }

        .title-box {
            background: #1b5e20;
            color: #fff;
            text-align: center;
            padding: 5px 10px 4px;
            border: 1px solid #145214;
        }
        .title-main {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .title-sub {
            color: #ffeb3b;
            font-size: 8px;
            font-weight: bold;
            margin-top: 2px;
            letter-spacing: 0.5px;
        }

        .meta-box {
            border: 1px solid #1b5e20;
            padding: 4px 6px;
            text-align: left;
            font-size: 8px;
            line-height: 1.35;
        }
        .meta-box strong { color: #1b5e20; }

        .body { width: 100%; border-collapse: collapse; margin-top: 4px; }
        .body > tbody > tr > td { vertical-align: top; border: none; padding: 0; }

        .left-col { width: 52%; padding-right: 8px; }
        .right-col { width: 48%; }

        .field {
            margin-bottom: 7px;
            font-size: 9px;
        }
        .field-label {
            font-weight: bold;
            color: #1b5e20;
            display: inline;
        }
        .field-line {
            display: inline;
            border-bottom: 1px dotted #666;
            min-width: 70%;
            padding: 0 4px 1px;
            color: #111;
        }

        .prod-row { margin-top: 2px; }
        .prod-label { font-weight: bold; color: #1b5e20; margin-right: 6px; }
        .chk {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #1b5e20;
            text-align: center;
            font-size: 8px;
            line-height: 9px;
            margin-right: 3px;
            vertical-align: middle;
        }
        .chk-on { background: #1b5e20; color: #fff; font-weight: bold; }
        .chk-item { margin-right: 10px; white-space: nowrap; }

        .pesee { width: 100%; border-collapse: collapse; border: 1px solid #1b5e20; }
        .pesee th {
            background: #1b5e20;
            color: #fff;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
            padding: 4px 6px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .pesee td {
            border: 1px solid #1b5e20;
            padding: 5px 7px;
            font-size: 9px;
        }
        .pesee .lbl { width: 58%; color: #333; }
        .pesee .val { width: 42%; text-align: right; font-weight: bold; }
        .pesee .net-row { background: #e8f5e9; }
        .pesee .net-row .lbl,
        .pesee .net-row .val {
            color: #1b5e20;
            font-weight: bold;
            font-size: 10px;
        }

        .footer-sig { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .footer-sig td { border: none; vertical-align: bottom; padding: 0; font-size: 8px; }
        .sig-title { color: #333; margin-bottom: 14px; }
        .sig-line {
            border-bottom: 1px solid #333;
            width: 85%;
            height: 1px;
        }
        .merci {
            text-align: center;
            color: #2e7d32;
            font-style: italic;
            font-size: 10px;
            font-weight: bold;
            padding: 0 4px 2px;
        }
        .copie {
            text-align: right;
            color: #888;
            font-size: 7px;
            margin-top: 3px;
        }
    </style>
</head>
<body>
@php
    $dateMvt = $m->date ? \Carbon\Carbon::parse($m->date)->format('d/m/Y') : now()->format('d/m/Y');
    $numero = $m->numero_ticket ?: ($m->code ?? '—');
    $producteur = trim(trim((string) ($m->nom ?? '')).' '.trim((string) ($m->prenom ?? '')));
    $produitRaw = mb_strtolower((string) ($m->produit ?? ''), 'UTF-8');
    $isHevea = str_contains($produitRaw, 'hévéa')
        || str_contains($produitRaw, 'hevea')
        || str_contains($produitRaw, 'heve');
    $isGraines = str_contains($produitRaw, 'graine');
    if (! $isHevea && ! $isGraines) {
        $isHevea = true;
    }
    $poidsNet = number_format((float) ($m->quantite ?? 0), 0, ',', ' ');
    $montant = (float) ($m->montant_total ?? 0);
    $montantFmt = $montant > 0
        ? number_format($montant, 0, ',', ' ').' FCFA'
        : '—';
    $copies = ['Original', 'Duplicata producteur', 'Duplicata pont'];
@endphp

<div class="page-wrap">
@foreach ($copies as $i => $copieLabel)
    <div class="recu">
        <table class="hdr">
            <tr>
                <td style="width:28%;">
                    @if(!empty($logoPath) && file_exists($logoPath))
                        <img src="{{ $logoPath }}" alt="PGF" style="max-width:110px;max-height:62px;">
                    @endif
                </td>
                <td style="width:44%;padding:0 6px;">
                    <div class="title-box">
                        <div class="title-main">Reçu de pesage</div>
                    </div>
                </td>
                <td style="width:28%;">
                    <div class="meta-box">
                        <div><strong>N° :</strong> {{ $numero }}</div>
                        <div><strong>Date :</strong> {{ $dateMvt }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="body">
            <tr>
                <td class="left-col">
                    <div class="field">
                        <span class="field-label">Producteur :</span>
                        <span class="field-line">{{ $producteur !== '' ? $producteur : '…………………………………' }}</span>
                    </div>
                    <div class="field prod-row">
                        <span class="prod-label">Produit :</span>
                        <span class="chk-item">
                            <span class="chk {{ $isGraines ? 'chk-on' : '' }}">{{ $isGraines ? '✓' : '' }}</span> Graines
                        </span>
                        <span class="chk-item">
                            <span class="chk {{ $isHevea ? 'chk-on' : '' }}">{{ $isHevea ? '✓' : '' }}</span> Hévéa
                        </span>
                    </div>
                    @if(!empty($m->contact))
                        <div class="field" style="margin-top:6px;font-size:8px;color:#555;">
                            Contact : {{ $m->contact }}
                        </div>
                    @endif
                    @if(!empty($pont['nom_pont']))
                        <div class="field" style="margin-top:2px;font-size:8px;color:#555;">
                            Pont : {{ $pont['nom_pont'] }}
                        </div>
                    @endif
                </td>
                <td class="right-col">
                    <table class="pesee">
                        <tr>
                            <th colspan="2">Détails de la pesée</th>
                        </tr>
                        <tr class="net-row">
                            <td class="lbl">Poids net</td>
                            <td class="val">{{ $poidsNet }} kg</td>
                        </tr>
                        <tr>
                            <td class="lbl">Montant</td>
                            <td class="val">{{ $montantFmt }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="footer-sig">
            <tr>
                <td style="width:32%;">
                    <div class="sig-title">Signature du peseur</div>
                    <div class="sig-line"></div>
                </td>
                <td style="width:36%;" class="merci">Merci pour votre confiance !</td>
                <td style="width:32%;">
                    <div class="sig-title" style="text-align:right;">Signature du producteur</div>
                    <div class="sig-line" style="margin-left:auto;"></div>
                </td>
            </tr>
        </table>
        <div class="copie">{{ $copieLabel }}</div>
    </div>

    @if ($i < count($copies) - 1)
        <div class="cut">✂ — découper ici —</div>
    @endif
@endforeach
</div>
</body>
</html>
