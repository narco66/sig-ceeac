<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $dataset->title }} — Portail Open Data CEEAC</title>
    <meta name="description" content="{{ Str::limit($dataset->description, 160) }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        :root { --ceeac-blue: #1A3A5C; }
        body { background: #f4f6f9; }
        .od-navbar { background: #fff; border-bottom: 1px solid #e5e9f0; padding: 12px 0; }
        .od-navbar a { color: var(--ceeac-blue); text-decoration: none; font-weight: 600; }
        .meta-table th { width: 200px; color: #6b7280; font-weight: normal; font-size: 13px; padding: .5rem 1.5rem; }
        .meta-table td { font-size: 13px; }
    </style>
</head>
<body>

<div class="od-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('opendata.index') }}" class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--ceeac-blue);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;">SIG</div>
            <div>
                <div style="font-size:14px;font-weight:800;color:var(--ceeac-blue);">SIG-CEEAC</div>
                <div style="font-size:10px;color:#6b7280;margin-top:-2px;">Portail Open Data</div>
            </div>
        </a>
        <a href="{{ route('opendata.index') }}" style="font-size:13px;">
            <i class="bi bi-arrow-left me-1"></i> Retour au catalogue
        </a>
    </div>
</div>

<div class="container py-4">
    <nav aria-label="breadcrumb" style="font-size:13px;">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('opendata.index') }}">Portail Open Data</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($dataset->title, 50) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Entête --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success"><i class="bi bi-unlock me-1"></i>Ouvert</span>
                    <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:11px;">{{ strtoupper($dataset->format) }}</span>
                    @if($dataset->category)
                    <span class="badge bg-light text-dark border" style="font-size:11px;">{{ $dataset->category->name }}</span>
                    @endif
                </div>
                <h1 style="font-size:1.5rem;font-weight:800;color:var(--ceeac-blue);">{{ $dataset->title }}</h1>
                <p class="text-muted mb-0" style="font-family:monospace;font-size:12px;">{{ $dataset->code }} · v{{ $dataset->version }}</p>
            </div>

            {{-- Description --}}
            @if($dataset->description)
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-file-text me-2"></i>Description
                </h5>
                <p style="font-size:14px;line-height:1.8;">{{ $dataset->description }}</p>
            </div>
            @endif

            {{-- Mots-clés --}}
            @if($dataset->keywords)
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-tags me-2"></i>Mots-clés
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($dataset->keywords as $kw)
                    <span class="badge bg-light text-dark border px-3 py-2" style="font-size:12px;">{{ $kw }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Généalogie --}}
            @if($dataset->lineage)
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-journal-text me-2"></i>Généalogie / Provenance
                </h5>
                <p style="font-size:13px;line-height:1.7;color:#374151;">{{ $dataset->lineage }}</p>
            </div>
            @endif

            {{-- Métadonnées --}}
            <div class="bg-white rounded-3 border mb-4">
                <div class="p-4 border-bottom">
                    <h5 class="fw-bold mb-0" style="color:var(--ceeac-blue);font-size:15px;">
                        <i class="bi bi-card-list me-2"></i>Métadonnées
                    </h5>
                </div>
                <table class="table meta-table mb-0">
                    <tbody>
                        <tr><th>Format</th><td><code>{{ strtoupper($dataset->format) }}</code></td></tr>
                        <tr><th>Licence</th><td>{{ $dataset->license ?? 'Non spécifiée' }}</td></tr>
                        <tr><th>Langue</th><td>{{ strtoupper($dataset->language) }}</td></tr>
                        <tr><th>Organisation source</th><td>{{ $dataset->source_organisation ?? '—' }}</td></tr>
                        @if($dataset->spatial_resolution_m)
                        <tr><th>Résolution spatiale</th><td>{{ number_format($dataset->spatial_resolution_m, 2) }} m</td></tr>
                        @endif
                        @if($dataset->feature_count)
                        <tr><th>Nb. d'entités</th><td>{{ number_format($dataset->feature_count, 0, ',', ' ') }}</td></tr>
                        @endif
                        @if($dataset->data_start_date || $dataset->data_end_date)
                        <tr>
                            <th>Couverture temporelle</th>
                            <td>{{ $dataset->data_start_date?->format('d/m/Y') ?? '?' }} → {{ $dataset->data_end_date?->format('d/m/Y') ?? '?' }}</td>
                        </tr>
                        @endif
                        @if($dataset->publication_date)
                        <tr><th>Date de publication</th><td>{{ $dataset->publication_date->format('d/m/Y') }}</td></tr>
                        @endif
                        @if($dataset->bbox_min_x !== null)
                        <tr>
                            <th>Étendue spatiale</th>
                            <td style="font-family:monospace;font-size:12px;">
                                [{{ $dataset->bbox_min_x }}, {{ $dataset->bbox_min_y }}] → [{{ $dataset->bbox_max_x }}, {{ $dataset->bbox_max_y }}]
                            </td>
                        </tr>
                        @endif
                        <tr><th>Téléchargements</th><td>{{ number_format($dataset->download_count) }}</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Pays --}}
            @if($dataset->countries->isNotEmpty())
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-flag me-2"></i>Pays membres concernés
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($dataset->countries as $country)
                    <span class="badge bg-light text-dark border px-3 py-2" style="font-size:12px;">{{ $country->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Téléchargement --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-cloud-download me-2"></i>Accéder aux données
                </h5>
                @if($dataset->hasFile())
                @auth
                <a href="{{ route('datasets.download', $dataset) }}"
                   class="btn w-100 mb-2 fw-semibold"
                   style="background:var(--ceeac-blue);color:#fff;border-radius:8px;padding:12px;">
                    <i class="bi bi-download me-2"></i>Télécharger le fichier
                    @if($dataset->file_size_human)
                    <span class="badge bg-white text-dark ms-1" style="font-size:10px;">{{ $dataset->file_size_human }}</span>
                    @endif
                </a>
                <div class="text-muted" style="font-size:11px;text-align:center;">
                    {{ $dataset->file_original_name }}
                </div>
                @else
                <a href="{{ route('login') }}"
                   class="btn w-100 mb-2"
                   style="background:#e9ecef;color:#374151;border-radius:8px;padding:12px;">
                    <i class="bi bi-person me-2"></i>Connexion pour télécharger
                </a>
                @endauth
                @else
                <div class="text-center text-muted" style="font-size:13px;">
                    <i class="bi bi-file-x fs-2 d-block mb-2 opacity-25"></i>
                    Aucun fichier disponible
                </div>
                @endif
            </div>

            {{-- Infos rapides --}}
            <div class="bg-white rounded-3 border p-4">
                <h5 class="fw-bold mb-3" style="color:var(--ceeac-blue);font-size:15px;">
                    <i class="bi bi-info-circle me-2"></i>Informations
                </h5>
                <div class="d-flex flex-column gap-2" style="font-size:13px;">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Identifiant</span>
                        <code style="font-size:12px;">{{ $dataset->code }}</code>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Version</span>
                        <span>v{{ $dataset->version }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Mis à jour</span>
                        <span>{{ $dataset->updated_at->format('d/m/Y') }}</span>
                    </div>
                    @if($dataset->owner)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Publié par</span>
                        <span>{{ $dataset->owner->name }}</span>
                    </div>
                    @endif
                </div>

                <div class="mt-3 pt-3 border-top">
                    <a href="{{ route('opendata.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-arrow-left me-1"></i>Retour au catalogue
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
