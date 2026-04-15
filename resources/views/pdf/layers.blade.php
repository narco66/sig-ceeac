@php
    $pdfTitle    = 'Rapport — Couches SIG';
    $pdfSubtitle = $stats['total'] . ' couche(s) · ' . $stats['published'] . ' publiée(s)';
@endphp
@include('pdf._header')

<div class="stats-row">
    <div class="stat-box">
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-label">Total couches</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $stats['published'] }}</div>
        <div class="stat-label">Publiées</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $stats['draft'] }}</div>
        <div class="stat-label">Brouillons</div>
    </div>
    <div class="stat-box">
        <div class="stat-val">{{ $stats['public'] }}</div>
        <div class="stat-label">Publiques</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Code</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Organisation</th>
            <th>Géométrie</th>
            <th>Statut</th>
            <th>Public</th>
            <th>SRC</th>
            <th>Workspace</th>
            <th>Créé le</th>
        </tr>
    </thead>
    <tbody>
        @forelse($layers as $i => $layer)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $layer->code ?? '—' }}</td>
            <td><strong>{{ $layer->name }}</strong></td>
            <td>{{ $layer->category?->name ?? '—' }}</td>
            <td>{{ $layer->organisation?->name ?? '—' }}</td>
            <td>{{ $layer->geometry_type ?? '—' }}</td>
            <td><span class="badge badge-{{ $layer->status }}">{{ $layer->status }}</span></td>
            <td>{{ $layer->is_public ? 'Oui' : 'Non' }}</td>
            <td>{{ $layer->crs?->code ?? '—' }}</td>
            <td>{{ $layer->geoserver_workspace ?? '—' }}</td>
            <td>{{ $layer->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="11" style="text-align:center;padding:20px;color:#6c757d;">Aucune couche trouvée.</td></tr>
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
