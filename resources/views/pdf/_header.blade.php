<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $pdfTitle ?? 'Rapport SIG-CEEAC' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }

        .header { background: #1A3A5C; color: #fff; padding: 14px 20px; margin-bottom: 16px; }
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .header-org { font-size: 8px; opacity: .7; letter-spacing: .5px; text-transform: uppercase; }
        .header-title { font-size: 16px; font-weight: bold; margin-top: 4px; }
        .header-subtitle { font-size: 9px; opacity: .8; margin-top: 2px; }
        .header-meta { font-size: 8px; opacity: .75; text-align: right; line-height: 1.6; }

        table { width: 100%; border-collapse: collapse; margin-top: 0; }
        thead tr { background: #1A3A5C; color: #fff; }
        thead th { padding: 6px 8px; font-size: 8.5px; font-weight: bold; text-align: left; }
        tbody tr:nth-child(even) { background: #f4f7fb; }
        tbody tr { border-bottom: 1px solid #e0e7f0; }
        tbody td { padding: 5px 8px; font-size: 9px; vertical-align: top; }

        .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .badge-published { background: #1A3A5C; color: #fff; }
        .badge-draft      { background: #6c757d; color: #fff; }
        .badge-validated  { background: #198754; color: #fff; }
        .badge-submitted  { background: #0dcaf0; color: #222; }
        .badge-under_review { background: #fd7e14; color: #fff; }
        .badge-rejected   { background: #dc3545; color: #fff; }
        .badge-archived   { background: #adb5bd; color: #222; }

        .stats-row { display: flex; gap: 12px; margin-bottom: 14px; }
        .stat-box { flex: 1; background: #f4f7fb; border-left: 3px solid #1A3A5C; padding: 8px 12px; border-radius: 2px; }
        .stat-val { font-size: 18px; font-weight: bold; color: #1A3A5C; }
        .stat-label { font-size: 8px; color: #6c757d; text-transform: uppercase; letter-spacing: .4px; margin-top: 2px; }

        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8px; color: #adb5bd;
                  border-top: 1px solid #e0e7f0; padding: 5px 20px; display: flex;
                  justify-content: space-between; background: #fff; }
        .page-num::after { content: counter(page); }

        @page { margin: 15mm 12mm 18mm 12mm; }
    </style>
</head>
<body>
<div class="header">
    <div class="header-top">
        <div>
            <div class="header-org">Communauté Économique des États de l'Afrique Centrale · SIG-CEEAC</div>
            <div class="header-title">{{ $pdfTitle ?? 'Rapport' }}</div>
            <div class="header-subtitle">{{ $pdfSubtitle ?? '' }}</div>
        </div>
        <div class="header-meta">
            Généré le {{ now()->isoFormat('D MMMM YYYY [à] HH:mm') }}<br>
            {{ now()->isoFormat('dddd') }}
        </div>
    </div>
</div>
