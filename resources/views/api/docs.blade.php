@php
    $title = 'API REST V1';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'API REST V1'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-code-slash me-2 text-ceeac"></i>API REST V1
            </h1>
            <p class="sig-page-subtitle">Documentation et gestion des tokens Sanctum · Base URL : <code>{{ $baseUrl }}</code></p>
        </div>
    </div>

    @if(session('new_token'))
    <div class="alert alert-success border-0 mb-4" style="border-radius:10px;font-size:13px;">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Token créé — copiez-le maintenant, il ne sera plus affiché :</strong>
        <div class="mt-2 p-2 bg-white rounded border d-flex align-items-center gap-2">
            <code id="new-token-val" style="font-size:12px;word-break:break-all;flex:1;">{{ session('new_token') }}</code>
            <button onclick="navigator.clipboard.writeText(document.getElementById('new-token-val').textContent);this.innerHTML='<i class=\'bi bi-check-lg\'></i>'"
                    class="btn btn-sm btn-outline-success" style="flex-shrink:0;">
                <i class="bi bi-clipboard"></i>
            </button>
        </div>
    </div>
    @endif

    <div class="row g-4">

        {{-- Gestion des tokens --}}
        <div class="col-lg-4">
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-key-fill me-2 text-ceeac"></i>Mes tokens ({{ $tokens->count() }}/5)</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('api.tokens.create') }}" class="mb-3">
                        @csrf
                        <div class="d-flex gap-2">
                            <input type="text" name="token_name" class="form-control form-control-sm @error('token_name') is-invalid @enderror"
                                   placeholder="Nom du token (ex: postman-dev)"
                                   value="{{ old('token_name') }}" maxlength="80" required>
                            <button type="submit" class="btn-ceeac" style="white-space:nowrap;font-size:12px;">
                                <i class="bi bi-plus-lg"></i> Créer
                            </button>
                        </div>
                        @error('token_name')
                        <div class="text-danger mt-1" style="font-size:11.5px;">{{ $message }}</div>
                        @enderror
                    </form>

                    @if($tokens->isEmpty())
                    <p class="text-muted text-center py-3" style="font-size:13px;">
                        <i class="bi bi-key fs-3 d-block mb-2 opacity-25"></i>
                        Aucun token actif
                    </p>
                    @else
                    <ul class="list-group list-group-flush">
                        @foreach($tokens as $token)
                        <li class="list-group-item px-0 py-2 d-flex align-items-center gap-2" style="font-size:12px;">
                            <i class="bi bi-key text-ceeac"></i>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $token->name }}</div>
                                <div class="text-muted" style="font-size:10.5px;">
                                    Créé {{ $token->created_at->diffForHumans() }}
                                    @if($token->last_used_at)
                                    · Utilisé {{ $token->last_used_at->diffForHumans() }}
                                    @else
                                    · Jamais utilisé
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('api.tokens.revoke', $token) }}"
                                  onsubmit="return confirm('Révoquer ce token ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:11px;" title="Révoquer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>

            {{-- Utilisation rapide --}}
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-terminal me-2 text-ceeac"></i>Utilisation</h6>
                </div>
                <div class="sig-card-body" style="font-size:12px;">
                    <p class="text-muted mb-2">Ajoutez le token dans l'en-tête HTTP :</p>
                    <pre class="bg-light rounded p-2 mb-3" style="font-size:11px;overflow-x:auto;">Authorization: Bearer &lt;votre-token&gt;</pre>
                    <p class="text-muted mb-2">Ou via cURL :</p>
                    <pre class="bg-light rounded p-2" style="font-size:11px;overflow-x:auto;">curl -H "Authorization: Bearer &lt;token&gt;" \
  {{ $baseUrl }}/layers</pre>
                </div>
            </div>
        </div>

        {{-- Référence des endpoints --}}
        <div class="col-lg-8">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-list-ul me-2 text-ceeac"></i>Endpoints disponibles</h6>
                    <span class="badge bg-light text-dark border" style="font-size:11px;">v1</span>
                </div>
                <div class="sig-card-body p-0">
                    @php
                    $groups = [
                        [
                            'name' => 'Authentification',
                            'icon' => 'bi-shield-lock',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'POST', 'path' => '/tokens', 'desc' => 'Créer un token Sanctum (email + password + device_name)'],
                                ['method' => 'GET',  'path' => '/tokens', 'desc' => 'Lister ses tokens actifs', 'auth' => true],
                                ['method' => 'DELETE','path' => '/tokens', 'desc' => 'Révoquer le token courant', 'auth' => true],
                                ['method' => 'GET',  'path' => '/me',     'desc' => 'Profil utilisateur + rôles + permissions', 'auth' => true],
                            ],
                        ],
                        [
                            'name' => 'Couches SIG',
                            'icon' => 'bi-layers',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/layers', 'desc' => 'Couches publiées et publiques · ?category_id, geometry_type, search, per_page'],
                                ['method' => 'GET', 'path' => '/layers/{id}', 'desc' => 'Détail d\'une couche (WMS URL, bbox, organisation)'],
                            ],
                        ],
                        [
                            'name' => 'Jeux de données',
                            'icon' => 'bi-database',
                            'auth' => true,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/datasets', 'desc' => 'Datasets publiés · ?format, access_type, search, per_page', 'auth' => true],
                                ['method' => 'GET', 'path' => '/datasets/{id}', 'desc' => 'Détail d\'un dataset', 'auth' => true],
                            ],
                        ],
                        [
                            'name' => 'Documents',
                            'icon' => 'bi-file-earmark',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/documents', 'desc' => 'Documents publiés open access · ?type, search, per_page'],
                                ['method' => 'GET', 'path' => '/documents/{id}', 'desc' => 'Détail d\'un document + URL de téléchargement'],
                            ],
                        ],
                        [
                            'name' => 'Projets',
                            'icon' => 'bi-kanban',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/projects', 'desc' => 'Projets publics (ou tous si authentifié + permission) · ?status, search'],
                                ['method' => 'GET', 'path' => '/projects/{id}', 'desc' => 'Détail d\'un projet'],
                            ],
                        ],
                        [
                            'name' => 'Pays membres',
                            'icon' => 'bi-flag',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/countries', 'desc' => 'Liste des pays membres · ?members_only=true'],
                                ['method' => 'GET', 'path' => '/countries/{id}', 'desc' => 'Détail d\'un pays'],
                            ],
                        ],
                        [
                            'name' => 'Unités administratives',
                            'icon' => 'bi-diagram-3',
                            'auth' => true,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/admin-units', 'desc' => 'Découpage territorial · ?country_id, level, parent_id, search', 'auth' => true],
                                ['method' => 'GET', 'path' => '/admin-units/{id}', 'desc' => 'Détail d\'une unité + hiérarchie parente', 'auth' => true],
                            ],
                        ],
                        [
                            'name' => 'Services OGC',
                            'icon' => 'bi-cloud-upload',
                            'auth' => true,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/services/wms', 'desc' => 'URL et couches du service WMS GeoServer', 'auth' => true],
                                ['method' => 'GET', 'path' => '/services/wfs', 'desc' => 'URL du service WFS GeoServer', 'auth' => true],
                            ],
                        ],
                        [
                            'name' => 'Santé',
                            'icon' => 'bi-heart-pulse',
                            'auth' => false,
                            'endpoints' => [
                                ['method' => 'GET', 'path' => '/health', 'desc' => 'Statut de l\'API, version, timestamp'],
                            ],
                        ],
                    ];

                    $methodColors = [
                        'GET'    => 'success',
                        'POST'   => 'primary',
                        'PUT'    => 'warning',
                        'PATCH'  => 'warning',
                        'DELETE' => 'danger',
                    ];
                    @endphp

                    @foreach($groups as $group)
                    <div class="border-bottom">
                        <div class="px-4 py-2 d-flex align-items-center gap-2"
                             style="background:#f8fafc;font-size:12px;font-weight:700;color:var(--ceeac-blue-dark);letter-spacing:.3px;">
                            <i class="bi {{ $group['icon'] }} text-ceeac"></i>
                            {{ $group['name'] }}
                            @if($group['auth'])
                            <span class="badge bg-warning text-dark ms-1" style="font-size:9px;font-weight:600;">AUTH</span>
                            @endif
                        </div>
                        @foreach($group['endpoints'] as $ep)
                        <div class="px-4 py-2 d-flex align-items-start gap-3 border-top" style="font-size:12.5px;">
                            <span class="badge bg-{{ $methodColors[$ep['method']] ?? 'secondary' }} flex-shrink-0"
                                  style="font-size:10px;font-family:monospace;min-width:52px;text-align:center;">
                                {{ $ep['method'] }}
                            </span>
                            <div class="flex-grow-1">
                                <code style="font-size:12px;color:var(--ceeac-blue-dark);">{{ $baseUrl }}{{ $ep['path'] }}</code>
                                <div class="text-muted mt-1" style="font-size:11.5px;">{{ $ep['desc'] }}</div>
                            </div>
                            @if(!empty($ep['auth']))
                            <i class="bi bi-lock-fill text-warning flex-shrink-0 mt-1" title="Authentification requise" style="font-size:12px;"></i>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
