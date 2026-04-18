<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portail Open Data — SIG-CEEAC</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --ceeac-blue: #1A3A5C;
            --ceeac-blue-dark: #0f2237;
        }
        body { background: #f4f6f9; }
        .od-hero {
            background: linear-gradient(135deg, #1A3A5C 0%, #2B5EA7 100%);
            color: #fff;
            padding: 3rem 0 2rem;
        }
        .od-hero h1 { font-size: 2rem; font-weight: 800; }
        .od-hero p { opacity: .85; }
        .od-stat-badge {
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 8px;
            padding: 10px 20px;
            text-align: center;
        }
        .od-stat-badge .num { font-size: 1.6rem; font-weight: 800; }
        .od-stat-badge .lbl { font-size: 11px; opacity: .8; text-transform: uppercase; letter-spacing: .4px; }
        .od-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e9f0;
            transition: box-shadow .2s, transform .15s;
        }
        .od-card:hover { box-shadow: 0 6px 24px rgba(26,58,92,.12); transform: translateY(-2px); }
        .od-format-badge {
            font-family: monospace;
            font-size: 10px;
            background: #e9ecef;
            color: #495057;
            padding: 2px 8px;
            border-radius: 4px;
        }
        .od-navbar {
            background: #fff;
            border-bottom: 1px solid #e5e9f0;
            padding: 12px 0;
        }
        .od-navbar a { color: var(--ceeac-blue); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

{{-- Navbar --}}
<div class="od-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('opendata.index') }}" class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--ceeac-blue);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;">SIG</div>
            <div>
                <div style="font-size:14px;font-weight:800;color:var(--ceeac-blue);">SIG-CEEAC</div>
                <div style="font-size:10px;color:#6b7280;margin-top:-2px;">Portail Open Data</div>
            </div>
        </a>
        <div class="d-flex gap-3 align-items-center" style="font-size:13px;">
            @auth
            <a href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2 me-1"></i>Tableau de bord</a>
            @else
            <a href="{{ route('login') }}"><i class="bi bi-person me-1"></i>Connexion</a>
            @endauth
        </div>
    </div>
</div>

{{-- Hero --}}
<div class="od-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1><i class="bi bi-globe2 me-3"></i>Données ouvertes CEEAC</h1>
                <p class="lead mb-3">Accédez librement aux données géospatiales publiées par la Commission Économique des États de l'Afrique Centrale et ses États membres.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="od-stat-badge">
                        <div class="num">{{ $stats['datasets_count'] }}</div>
                        <div class="lbl">Jeux de données</div>
                    </div>
                    <div class="od-stat-badge">
                        <div class="num">{{ $stats['layers_count'] }}</div>
                        <div class="lbl">Couches SIG</div>
                    </div>
                    <div class="od-stat-badge">
                        <div class="num">{{ $stats['formats_count'] }}</div>
                        <div class="lbl">Formats disponibles</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                {{-- Recherche --}}
                <form method="GET" action="{{ route('opendata.index') }}">
                    <div class="input-group" style="border-radius:10px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.2);">
                        <input type="text" name="search" class="form-control border-0" style="font-size:15px;padding:14px 18px;"
                               placeholder="Rechercher des données…" value="{{ request('search') }}">
                        <button class="btn" style="background:#fd7e14;color:#fff;padding:14px 22px;font-weight:600;">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <select name="format" class="form-select form-select-sm" style="background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.3);color:#fff;font-size:12px;">
                            <option value="" style="color:#333;">Tous les formats</option>
                            @foreach($formats as $fmt)
                            <option value="{{ $fmt }}" @selected(request('format') === $fmt) style="color:#333;">{{ strtoupper($fmt) }}</option>
                            @endforeach
                        </select>
                        <select name="category_id" class="form-select form-select-sm" style="background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.3);color:#fff;font-size:12px;">
                            <option value="" style="color:#333;">Toutes les catégories</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id) style="color:#333;">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @if(request()->hasAny(['search','format','category_id']))
                        <a href="{{ route('opendata.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;white-space:nowrap;">
                            <i class="bi bi-x"></i>
                        </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- Jeux de données --}}
    <h4 class="fw-bold mb-3" style="color:var(--ceeac-blue);">
        <i class="bi bi-database-fill me-2"></i>Jeux de données ouverts
        <span class="badge bg-light text-dark border ms-2" style="font-size:13px;">{{ $datasets->total() }}</span>
    </h4>

    @if($datasets->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-database fs-1 d-block mb-3 opacity-25"></i>
        <p>Aucun jeu de données disponible pour ces critères.</p>
    </div>
    @else
    <div class="row g-3 mb-4">
        @foreach($datasets as $ds)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('opendata.dataset', $ds) }}" class="text-decoration-none">
                <div class="od-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <span class="od-format-badge">{{ strtoupper($ds->format) }}</span>
                        <span class="badge bg-success" style="font-size:10px;"><i class="bi bi-unlock me-1"></i>Ouvert</span>
                    </div>
                    <h6 class="fw-bold mb-1" style="color:var(--ceeac-blue);line-height:1.4;">{{ $ds->title }}</h6>
                    <p class="text-muted mb-2 flex-grow-1" style="font-size:12px;line-height:1.5;">
                        {{ Str::limit($ds->description, 90) }}
                    </p>
                    @if($ds->keywords)
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @foreach(array_slice($ds->keywords, 0, 3) as $kw)
                        <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $kw }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="font-size:11px;color:#9ca3af;">
                        <span>{{ $ds->category?->name ?? '—' }}</span>
                        <span><i class="bi bi-cloud-download me-1"></i>{{ $ds->download_count }}</span>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @if($datasets->hasPages())
    <div class="d-flex justify-content-center mb-4">{{ $datasets->links() }}</div>
    @endif
    @endif

    {{-- Couches SIG publiques --}}
    @if($layers->isNotEmpty())
    <h4 class="fw-bold mb-3 mt-2" style="color:var(--ceeac-blue);">
        <i class="bi bi-layers-fill me-2"></i>Couches SIG publiées
        <span class="badge bg-light text-dark border ms-2" style="font-size:13px;">{{ $layers->count() }}</span>
    </h4>
    <div class="row g-3 mb-4">
        @foreach($layers as $layer)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('opendata.layer', $layer) }}" class="text-decoration-none">
                <div class="od-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <span class="badge bg-light text-dark border" style="font-size:10px;font-family:monospace;">
                            {{ $layer->geometry_type ?? 'SIG' }}
                        </span>
                        @if($layer->on_geoserver)
                        <span class="badge bg-info" style="font-size:10px;"><i class="bi bi-cloud me-1"></i>WMS</span>
                        @endif
                    </div>
                    <h6 class="fw-bold mb-1" style="color:var(--ceeac-blue);line-height:1.4;">{{ $layer->name }}</h6>
                    <p class="text-muted mb-2 flex-grow-1" style="font-size:12px;">
                        {{ Str::limit($layer->abstract, 80) ?: 'Couche géographique publiée.' }}
                    </p>
                    <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="font-size:11px;color:#9ca3af;">
                        <span>{{ $layer->category?->name ?? '—' }}</span>
                        <span style="font-family:monospace;">{{ $layer->code }}</span>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Footer --}}
    <div class="text-center py-4 border-top mt-4" style="font-size:12px;color:#9ca3af;">
        <p class="mb-1">© {{ date('Y') }} CEEAC — Commission Économique des États de l'Afrique Centrale</p>
        <p class="mb-0">Données publiées sous licence ouverte.
            @auth
            <a href="{{ route('dashboard') }}" class="ms-2">Accéder à la plateforme complète →</a>
            @else
            <a href="{{ route('login') }}" class="ms-2">Connexion →</a>
            @endauth
        </p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
