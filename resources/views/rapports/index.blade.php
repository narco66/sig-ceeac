@php
    $title = 'Rapports PDF';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Analyses', 'url' => route('analyses.index')],
        ['label' => 'Rapports PDF'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-file-earmark-pdf me-2 text-ceeac"></i>Rapports PDF
            </h1>
            <p class="sig-page-subtitle">Génération de rapports institutionnels exportables</p>
        </div>
        <a href="{{ route('analyses.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i>Voir les statistiques
        </a>
    </div>

    <div class="row g-4">

        {{-- Rapport de synthèse général --}}
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-file-earmark-bar-graph me-2 text-ceeac"></i>Synthèse générale
                    </h6>
                </div>
                <div class="sig-card-body">
                    <p class="text-muted" style="font-size:13px;">
                        Rapport consolidé de l'ensemble des ressources SIG : couches, datasets, documents et projets — avec statistiques par statut et répartition géographique.
                    </p>
                    <ul class="text-muted mb-4" style="font-size:12px;padding-left:1.2rem;">
                        <li>KPIs globaux de la plateforme</li>
                        <li>Répartition par statut de workflow</li>
                        <li>Récapitulatif des 4 modules</li>
                    </ul>
                    <form method="GET" action="{{ route('rapports.synthese') }}">
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-download me-2"></i>Télécharger la synthèse PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Rapport couches SIG --}}
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-layers me-2 text-ceeac"></i>Rapport — Couches SIG
                    </h6>
                </div>
                <div class="sig-card-body">
                    <p class="text-muted mb-3" style="font-size:13px;">
                        Liste complète des couches SIG avec statut, catégorie, organisation et informations GeoServer.
                    </p>
                    <form method="GET" action="{{ route('rapports.layers') }}" class="mb-2">
                        <div class="mb-3">
                            <label class="form-label" style="font-size:12px;font-weight:600;">Filtrer par statut</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Tous les statuts</option>
                                @foreach(['draft','submitted','under_review','validated','published','archived'] as $s)
                                <option value="{{ $s }}">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger en PDF
                        </button>
                    </form>
                    <a href="{{ route('analyses.export.layers') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-file-earmark-excel me-1"></i>Exporter en Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- Rapport datasets --}}
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-database me-2 text-ceeac"></i>Rapport — Jeux de données
                    </h6>
                </div>
                <div class="sig-card-body">
                    <p class="text-muted mb-3" style="font-size:13px;">
                        Inventaire des datasets avec métadonnées, organisation productrice, format et type d'accès.
                    </p>
                    <form method="GET" action="{{ route('rapports.datasets') }}" class="mb-2">
                        <div class="mb-3">
                            <label class="form-label" style="font-size:12px;font-weight:600;">Filtrer par statut</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Tous les statuts</option>
                                @foreach(['draft','submitted','under_review','validated','published','archived'] as $s)
                                <option value="{{ $s }}">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger en PDF
                        </button>
                    </form>
                    <a href="{{ route('analyses.export.datasets') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-file-earmark-excel me-1"></i>Exporter en Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- Export Excel --}}
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-file-earmark-excel me-2 text-ceeac"></i>Exports Excel
                    </h6>
                </div>
                <div class="sig-card-body">
                    <p class="text-muted mb-3" style="font-size:13px;">
                        Téléchargez l'intégralité des données en format Excel (.xlsx) pour analyse externe.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('analyses.export.layers') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                            <i class="bi bi-layers text-ceeac"></i>
                            <span>Couches SIG (.xlsx)</span>
                        </a>
                        <a href="{{ route('analyses.export.datasets') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                            <i class="bi bi-database text-ceeac"></i>
                            <span>Jeux de données (.xlsx)</span>
                        </a>
                        <a href="{{ route('analyses.export.documents') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark text-ceeac"></i>
                            <span>Documents (.xlsx)</span>
                        </a>
                        <a href="{{ route('analyses.export.projects') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                            <i class="bi bi-kanban text-ceeac"></i>
                            <span>Projets (.xlsx)</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info format --}}
        <div class="col-md-6 col-xl-4">
            <div class="sig-card h-100" style="background:linear-gradient(135deg,#f0f4fa 0%,#e8eef7 100%);">
                <div class="sig-card-body d-flex flex-column justify-content-center" style="padding:2rem;">
                    <i class="bi bi-info-circle text-ceeac fs-2 mb-3"></i>
                    <h6 class="fw-bold text-ceeac-dark mb-2">À propos des rapports</h6>
                    <ul class="text-muted mb-0" style="font-size:12.5px;padding-left:1.2rem;line-height:1.8;">
                        <li>Format PDF — orientation paysage pour les listes</li>
                        <li>Données en temps réel au moment de l'export</li>
                        <li>En-tête institutionnel CEEAC avec date de génération</li>
                        <li>Les exports Excel incluent toutes les colonnes</li>
                        <li>Requiert la permission <code>export-data</code></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
