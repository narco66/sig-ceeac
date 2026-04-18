<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Système d'Information Géographique de la CEEAC — Commission Économique des États de l'Afrique Centrale">

    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'SIG-CEEAC') }}</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SIG-CEEAC Styles -->
    @vite(['resources/css/app.css'])

    <!-- Stack for page-level styles -->
    @stack('styles')
</head>
<body>

{{-- Sidebar overlay (mobile) --}}
<div id="sidebar-overlay" class="sig-sidebar-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:1039;"></div>

<div class="sig-wrapper">

    {{-- ======================================================
         SIDEBAR
         ====================================================== --}}
    <aside class="sig-sidebar" id="sig-sidebar">

        {{-- Brand --}}
        <a href="{{ route('dashboard') }}" class="sig-brand">
            <div class="sig-brand-logo">SIG</div>
            <div class="sig-brand-text">
                <span class="sig-brand-name">SIG-CEEAC</span>
                <span class="sig-brand-sub">Système d'Information Géographique</span>
            </div>
        </a>

        {{-- Navigation --}}
        <nav class="sig-nav">

            {{-- Tableau de bord --}}
            <a href="{{ route('dashboard') }}"
               class="sig-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill sig-nav-icon"></i>
                Tableau de bord
            </a>

            {{-- ── MODULE CARTOGRAPHIE ── --}}
            <div class="sig-nav-section">Cartographie</div>

            <a href="#nav-cartes" data-bs-toggle="collapse"
               aria-expanded="{{ request()->is('cartes*') ? 'true' : 'false' }}"
               class="sig-nav-item {{ request()->is('cartes*') ? 'active' : '' }}">
                <i class="bi bi-map-fill sig-nav-icon"></i>
                Cartes & Couches
                <i class="bi bi-chevron-down sig-nav-arrow"></i>
            </a>
            <div class="collapse {{ request()->is('cartes*') ? 'show' : '' }}" id="nav-cartes">
                <div class="sig-nav-submenu">
                    <a href="{{ route('cartes.show') }}" class="sig-nav-item {{ request()->routeIs('cartes.show') ? 'active' : '' }}">
                        <i class="bi bi-map sig-nav-icon"></i> Visualisation
                    </a>
                    <a href="{{ route('layers.index') }}" class="sig-nav-item {{ request()->routeIs('layers.*') && !request()->routeIs('layers.create') ? 'active' : '' }}">
                        <i class="bi bi-layers-fill sig-nav-icon"></i> Couches SIG
                    </a>
                    @can('create-layers')
                    <a href="{{ route('layers.create') }}" class="sig-nav-item {{ request()->routeIs('layers.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle sig-nav-icon"></i> Nouvelle couche
                    </a>
                    @endcan
                </div>
            </div>

            <a href="#nav-donnees" data-bs-toggle="collapse"
               aria-expanded="{{ request()->is('datasets*') ? 'true' : 'false' }}"
               class="sig-nav-item {{ request()->is('datasets*') ? 'active' : '' }}">
                <i class="bi bi-database-fill sig-nav-icon"></i>
                Jeux de données
                <i class="bi bi-chevron-down sig-nav-arrow"></i>
            </a>
            <div class="collapse {{ request()->is('datasets*') ? 'show' : '' }}" id="nav-donnees">
                <div class="sig-nav-submenu">
                    <a href="{{ route('datasets.index') }}" class="sig-nav-item {{ request()->routeIs('datasets.index') ? 'active' : '' }}">
                        <i class="bi bi-collection sig-nav-icon"></i> Catalogue
                    </a>
                    @can('create-datasets')
                    <a href="{{ route('datasets.create') }}" class="sig-nav-item {{ request()->routeIs('datasets.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle sig-nav-icon"></i> Importer
                    </a>
                    @endcan
                </div>
            </div>

            {{-- ── MODULE RÉFÉRENTIELS ── --}}
            <div class="sig-nav-section">Référentiels</div>

            <a href="#nav-ref" data-bs-toggle="collapse"
               aria-expanded="{{ request()->is('referentiels*') ? 'true' : 'false' }}"
               class="sig-nav-item {{ request()->is('referentiels*') ? 'active' : '' }}">
                <i class="bi bi-globe-americas sig-nav-icon"></i>
                Territoire & Admin.
                <i class="bi bi-chevron-down sig-nav-arrow"></i>
            </a>
            <div class="collapse {{ request()->is('referentiels*') ? 'show' : '' }}" id="nav-ref">
                <div class="sig-nav-submenu">
                    <a href="{{ route('referentiels.pays.index') }}" class="sig-nav-item {{ request()->is('referentiels/pays*') ? 'active' : '' }}">
                        <i class="bi bi-flag sig-nav-icon"></i> Pays membres
                    </a>
                    <a href="{{ route('referentiels.unites.index') }}" class="sig-nav-item {{ request()->is('referentiels/unites*') ? 'active' : '' }}">
                        <i class="bi bi-geo sig-nav-icon"></i> Unités admin.
                    </a>
                    <a href="{{ route('organisations.index') }}" class="sig-nav-item {{ request()->is('organisations*') ? 'active' : '' }}">
                        <i class="bi bi-building sig-nav-icon"></i> Organisations
                    </a>
                </div>
            </div>

            @php
            $refThemActive = request()->is('referentiels/thematiques*')
                          || request()->is('referentiels/categories*')
                          || request()->is('referentiels/projections*');
            @endphp
            <a href="#nav-thematique" data-bs-toggle="collapse"
               aria-expanded="{{ $refThemActive ? 'true' : 'false' }}"
               class="sig-nav-item {{ $refThemActive ? 'active' : '' }}">
                <i class="bi bi-tags-fill sig-nav-icon"></i>
                Référentiels Thém.
                <i class="bi bi-chevron-down sig-nav-arrow"></i>
            </a>
            <div class="collapse {{ $refThemActive ? 'show' : '' }}" id="nav-thematique">
                <div class="sig-nav-submenu">
                    <a href="{{ route('referentiels.thematiques.index') }}"
                       class="sig-nav-item {{ request()->is('referentiels/thematiques*') ? 'active' : '' }}">
                        <i class="bi bi-tags sig-nav-icon"></i> Domaines thématiques
                    </a>
                    <a href="{{ route('referentiels.categories.index') }}"
                       class="sig-nav-item {{ request()->is('referentiels/categories*') ? 'active' : '' }}">
                        <i class="bi bi-folder sig-nav-icon"></i> Catégories couches
                    </a>
                    <a href="{{ route('referentiels.projections.index') }}"
                       class="sig-nav-item {{ request()->is('referentiels/projections*') ? 'active' : '' }}">
                        <i class="bi bi-crosshair sig-nav-icon"></i> Systèmes de coord.
                    </a>
                </div>
            </div>

            {{-- ── MODULE PROJETS ── --}}
            <div class="sig-nav-section">Projets & Documents</div>

            <a href="{{ route('projects.index') }}"
               class="sig-nav-item {{ request()->is('projects*') ? 'active' : '' }}">
                <i class="bi bi-kanban-fill sig-nav-icon"></i>
                Projets
            </a>

            <a href="{{ route('documents.index') }}"
               class="sig-nav-item {{ request()->is('documents*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-fill sig-nav-icon"></i>
                Documents
            </a>

            {{-- ── MODULE PARTAGE ── --}}
            <div class="sig-nav-section">Services & Partage</div>

            <a href="{{ route('services.index') }}"
               class="sig-nav-item {{ request()->is('services*') ? 'active' : '' }}">
                <i class="bi bi-cloud-upload-fill sig-nav-icon"></i>
                Services OGC
            </a>

            <a href="{{ route('api.docs') }}"
               class="sig-nav-item {{ request()->is('api*') ? 'active' : '' }}">
                <i class="bi bi-code-slash sig-nav-icon"></i>
                API REST
            </a>

            {{-- ── MODULE ANALYSE ── --}}
            @can('view-analytics')
            <div class="sig-nav-section">Analyse</div>

            <a href="{{ route('analyses.index') }}"
               class="sig-nav-item {{ request()->is('analyses*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill sig-nav-icon"></i>
                Tableaux analytiques
            </a>

            @can('export-data')
            <a href="{{ route('rapports.index') }}"
               class="sig-nav-item {{ request()->is('rapports*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill sig-nav-icon"></i>
                Rapports PDF
            </a>
            @endcan
            @endcan

            {{-- ── ADMINISTRATION ── --}}
            @canany(['manage-users', 'manage-roles', 'view-audit', 'manage-geoserver', 'manage-settings'])
            <div class="sig-nav-section">Administration</div>

            @can('manage-users')
            <a href="{{ route('admin.users.index') }}"
               class="sig-nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-people-fill sig-nav-icon"></i>
                Utilisateurs
            </a>
            @endcan

            @can('manage-roles')
            <a href="{{ route('admin.roles.index') }}"
               class="sig-nav-item {{ request()->is('admin/roles*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock-fill sig-nav-icon"></i>
                Rôles & Permissions
            </a>
            @endcan

            @can('view-audit')
            <a href="{{ route('admin.audit.index') }}"
               class="sig-nav-item {{ request()->is('admin/audit*') ? 'active' : '' }}">
                <i class="bi bi-journal-text sig-nav-icon"></i>
                Journal d'audit
            </a>
            @endcan

            @can('manage-geoserver')
            <a href="{{ route('admin.geoserver.index') }}"
               class="sig-nav-item {{ request()->is('admin/geoserver*') ? 'active' : '' }}">
                <i class="bi bi-cloud-upload-fill sig-nav-icon"></i>
                GeoServer
            </a>
            @endcan

            @can('manage-settings')
            <a href="{{ route('admin.settings.index') }}"
               class="sig-nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill sig-nav-icon"></i>
                Paramètres
            </a>
            @endcan
            @endcanany


        </nav>

        {{-- Sidebar footer --}}
        <div class="sig-sidebar-footer">
            <div>SIG-CEEAC v{{ config('app.version', '1.0.0') }}</div>
            <div>© {{ date('Y') }} CEEAC</div>
        </div>

    </aside>

    {{-- ======================================================
         MAIN
         ====================================================== --}}
    <div class="sig-main">

        {{-- ── TOPBAR ── --}}
        <header class="sig-topbar">
            {{-- Hamburger --}}
            <button class="sig-topbar-toggle d-lg-none" type="button" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>

            {{-- Breadcrumb --}}
            <div class="sig-topbar-breadcrumb d-none d-md-block">
                @isset($breadcrumbs)
                    @foreach($breadcrumbs as $crumb)
                        @if(!$loop->last)
                            <a href="{{ $crumb['url'] ?? '#' }}">{{ $crumb['label'] }}</a>
                            <span class="mx-1 text-muted">/</span>
                        @else
                            <span class="bc-current">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                @else
                    <span class="bc-current">{{ $title ?? 'Tableau de bord' }}</span>
                @endisset
            </div>

            <div class="sig-topbar-actions">

                {{-- Notifications --}}
                <div class="dropdown">
                    <button class="sig-topbar-btn" data-bs-toggle="dropdown" aria-label="Notifications">
                        <i class="bi bi-bell-fill"></i>
                        <span class="sig-notif-dot"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0" style="width:320px;border-radius:10px;overflow:hidden;">
                        <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between">
                            <strong style="font-size:13px;">Notifications</strong>
                            <a href="#" style="font-size:11px;" class="text-muted">Tout marquer lu</a>
                        </div>
                        <div class="py-4 text-center text-muted" style="font-size:13px;">
                            <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                            Aucune notification
                        </div>
                        <div class="border-top text-center py-2">
                            <a href="#" style="font-size:12px;">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                {{-- Help --}}
                <a href="#" class="sig-topbar-btn" title="Aide">
                    <i class="bi bi-question-circle-fill"></i>
                </a>

                {{-- User menu --}}
                <div class="dropdown">
                    <div class="sig-user-menu dropdown-toggle" data-bs-toggle="dropdown" id="user-dropdown">
                        <div class="sig-user-avatar">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="sig-user-info d-none d-md-flex">
                            <span class="sig-user-name">{{ Auth::user()->name ?? 'Utilisateur' }}</span>
                            <span class="sig-user-role">
                                {{ Auth::user()?->getRoleNames()?->first() ?? 'Invité' }}
                            </span>
                        </div>
                        <i class="bi bi-chevron-down ms-1 text-muted" style="font-size:11px;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" style="border-radius:10px;min-width:180px;">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle me-2"></i> Mon profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-bell me-2"></i> Préférences
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </header>

        {{-- ── FLASH MESSAGES ── --}}
        @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="px-4 pt-3">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show sig-flash-auto d-flex align-items-start gap-2" role="alert">
                <i class="bi bi-check-circle-fill mt-1"></i>
                <div>
                    <div>{{ session('success') }}</div>
                    @if(session('generated_password'))
                    <div class="mt-2">
                        Mot de passe généré :
                        <code>{{ session('generated_password') }}</code>
                    </div>
                    @endif
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show sig-flash-auto d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show sig-flash-auto d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show sig-flash-auto d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-info-circle-fill"></i>
                {{ session('info') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
        </div>
        @endif

        {{-- ── PAGE CONTENT ── --}}
        <main class="sig-content">
            {{ $slot }}
        </main>

        {{-- ── FOOTER ── --}}
        <footer class="sig-footer">
            <span>
                &copy; {{ date('Y') }}
                <strong>Commission Économique des États de l'Afrique Centrale (CEEAC)</strong>
                — SIG-CEEAC
            </span>
            <span class="d-none d-md-inline text-muted">
                Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}
            </span>
        </footer>

    </div>
</div>

{{-- Bootstrap 5 JS (CDN fallback, already bundled via Vite but also available) --}}
@stack('scripts')
@vite(['resources/js/app.js'])

</body>
</html>
