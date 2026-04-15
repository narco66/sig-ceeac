@php
    $pdfTitle    = 'Synthèse générale — SIG-CEEAC';
    $pdfSubtitle = 'Tableau de bord consolidé · ' . $data['generated_at']->isoFormat('D MMMM YYYY');
@endphp
@include('pdf._header')

<style>
    .section-title { font-size: 12px; font-weight: bold; color: #1A3A5C; border-bottom: 2px solid #1A3A5C;
                     padding-bottom: 5px; margin: 18px 0 10px; text-transform: uppercase; letter-spacing: .5px; }
    .grid-2 { display: flex; gap: 12px; margin-bottom: 14px; }
    .grid-2 > div { flex: 1; }
    .dist-table { width: 100%; font-size: 9px; }
    .dist-table td { padding: 4px 8px; }
    .dist-table tr:nth-child(even) { background: #f4f7fb; }
    .dist-table .bar-cell { width: 120px; }
    .bar-bg { background: #e0e7f0; border-radius: 2px; height: 8px; }
    .bar-fill { background: #1A3A5C; height: 8px; border-radius: 2px; }
</style>

{{-- KPIs --}}
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-val">{{ $data['layers']['total'] }}</div>
        <div class="stat-label">Couches SIG</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $data['layers']['published'] }}</div>
        <div class="stat-label">Publiées</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $data['datasets']['total'] }}</div>
        <div class="stat-label">Datasets</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $data['documents']['total'] }}</div>
        <div class="stat-label">Documents</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $data['documents']['downloads'] }}</div>
        <div class="stat-label">Téléchargements</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $data['projects']['active'] }}</div>
        <div class="stat-label">Projets actifs</div>
    </div>
</div>

{{-- Répartitions --}}
<div class="grid-2">
    {{-- Couches par statut --}}
    <div>
        <div class="section-title">Couches SIG par statut</div>
        @php $layersTotal = $data['layers']['by_status']->sum() ?: 1; @endphp
        <table class="dist-table">
            @foreach($data['layers']['by_status'] as $status => $count)
            <tr>
                <td style="width:100px;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$status) }}</td>
                <td style="width:40px;text-align:right;font-weight:bold;color:#1A3A5C;">{{ $count }}</td>
                <td class="bar-cell">
                    <div class="bar-bg"><div class="bar-fill" style="width:{{ round($count/$layersTotal*100) }}%;"></div></div>
                </td>
                <td style="width:35px;text-align:right;color:#6c757d;">{{ round($count/$layersTotal*100) }}%</td>
            </tr>
            @endforeach
        </table>
    </div>

    {{-- Couches par géométrie --}}
    <div>
        <div class="section-title">Couches par type de géométrie</div>
        @php $geomTotal = $data['layers']['by_geometry']->sum() ?: 1; @endphp
        <table class="dist-table">
            @foreach($data['layers']['by_geometry'] as $geom => $count)
            <tr>
                <td style="width:100px;font-weight:600;">{{ $geom ?? '—' }}</td>
                <td style="width:40px;text-align:right;font-weight:bold;color:#1A3A5C;">{{ $count }}</td>
                <td class="bar-cell">
                    <div class="bar-bg"><div class="bar-fill" style="width:{{ round($count/$geomTotal*100) }}%;"></div></div>
                </td>
                <td style="width:35px;text-align:right;color:#6c757d;">{{ round($count/$geomTotal*100) }}%</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

<div class="grid-2">
    {{-- Datasets par statut --}}
    <div>
        <div class="section-title">Datasets par statut</div>
        @php $dsTotal = $data['datasets']['by_status']->sum() ?: 1; @endphp
        <table class="dist-table">
            @foreach($data['datasets']['by_status'] as $status => $count)
            <tr>
                <td style="width:100px;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$status) }}</td>
                <td style="width:40px;text-align:right;font-weight:bold;color:#1A3A5C;">{{ $count }}</td>
                <td class="bar-cell">
                    <div class="bar-bg"><div class="bar-fill" style="width:{{ round($count/$dsTotal*100) }}%;"></div></div>
                </td>
                <td style="width:35px;text-align:right;color:#6c757d;">{{ round($count/$dsTotal*100) }}%</td>
            </tr>
            @endforeach
        </table>
    </div>

    {{-- Documents par type --}}
    <div>
        <div class="section-title">Documents par type</div>
        @php $docTotal = $data['documents']['by_type']->sum() ?: 1; @endphp
        <table class="dist-table">
            @foreach($data['documents']['by_type'] as $type => $count)
            <tr>
                <td style="width:100px;font-weight:600;text-transform:capitalize;">{{ $type ?? '—' }}</td>
                <td style="width:40px;text-align:right;font-weight:bold;color:#1A3A5C;">{{ $count }}</td>
                <td class="bar-cell">
                    <div class="bar-bg"><div class="bar-fill" style="width:{{ round($count/$docTotal*100) }}%;"></div></div>
                </td>
                <td style="width:35px;text-align:right;color:#6c757d;">{{ round($count/$docTotal*100) }}%</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

<div style="margin-top:24px;padding:10px 14px;background:#f0f4fa;border-left:3px solid #1A3A5C;font-size:9px;color:#4a5568;">
    <strong>Note :</strong> Ce rapport a été généré automatiquement par la plateforme SIG-CEEAC le {{ $data['generated_at']->isoFormat('D MMMM YYYY [à] HH:mm') }}.
    Les données reflètent l'état de la base au moment de la génération.
    <br>CEEAC · Communauté Économique des États de l'Afrique Centrale · sig-ceeac.org
</div>

<div class="footer">
    <span>SIG-CEEAC · Document confidentiel</span>
    <span>Page <span class="page-num"></span></span>
    <span>{{ now()->format('d/m/Y H:i') }}</span>
</div>
</body>
</html>
