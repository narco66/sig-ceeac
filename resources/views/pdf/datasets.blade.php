@php
    $pdfTitle    = 'Rapport — Jeux de données';
    $pdfSubtitle = $stats['total'] . ' dataset(s) · ' . $stats['published'] . ' publié(s) · ' . $stats['open'] . ' en accès libre';
@endphp
@include('pdf._header')

<div class="stats-row">
    <div class="stat-box">
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-label">Total datasets</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $stats['published'] }}</div>
        <div class="stat-label">Publiés</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $stats['open'] }}</div>
        <div class="stat-label">Accès libre</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Organisation</th>
            <th>Domaine</th>
            <th>Pays</th>
            <th>Format</th>
            <th>Accès</th>
            <th>Statut</th>
            <th>Version</th>
            <th>Créé le</th>
        </tr>
    </thead>
    <tbody>
        @forelse($datasets as $i => $dataset)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td><strong>{{ \Str::limit($dataset->title, 45) }}</strong></td>
            <td>{{ $dataset->organisation?->name ?? '—' }}</td>
            <td>{{ $dataset->thematicDomain?->name ?? '—' }}</td>
            <td>{{ $dataset->country?->name ?? '—' }}</td>
            <td>{{ $dataset->format ?? '—' }}</td>
            <td>{{ $dataset->access_type ?? '—' }}</td>
            <td><span class="badge badge-{{ $dataset->status }}">{{ $dataset->status }}</span></td>
            <td>{{ $dataset->version ?? '—' }}</td>
            <td>{{ $dataset->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="10" style="text-align:center;padding:20px;color:#6c757d;">Aucun dataset trouvé.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <span>SIG-CEEAC · Rapport confidentiel</span>
    <span>Page <span class="page-num"></span></span>
    <span>{{ now()->format('d/m/Y H:i') }}</span>
</div>
</body>
</html>
