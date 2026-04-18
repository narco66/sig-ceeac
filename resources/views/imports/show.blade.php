<x-app-layout>
    @php $title = 'Import : ' . $job->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Imports', 'url' => route('imports.index')],
        ['label' => $job->name],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-{{ $job->status->color() }} fs-6">
                    <i class="bi {{ $job->status->icon() }} me-1"></i>{{ $job->status->label() }}
                </span>
                <span class="badge bg-light text-dark border" style="font-family:monospace;">
                    {{ strtoupper($job->source_format) }}
                </span>
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-upload me-2 text-ceeac"></i>{{ $job->name }}
            </h1>
        </div>
        <div class="d-flex gap-2">
            @can('cancel', $job)
            @if($job->canCancel())
            <form method="POST" action="{{ route('imports.cancel', $job) }}">
                @csrf
                <button class="btn btn-outline-warning" onclick="return confirm('Annuler cet import ?')">
                    <i class="bi bi-stop-circle"></i> Annuler
                </button>
            </form>
            @endif
            @endcan
            @can('delete', $job)
            @if($job->status->isTerminal())
            <form method="POST" action="{{ route('imports.destroy', $job) }}"
                  onsubmit="return confirm('Supprimer définitivement ce job ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
            @endif
            @endcan
        </div>
    </div>

    <div class="row g-4" x-data="importStatus({{ $job->id }}, {{ $job->status->isTerminal() ? 'true' : 'false' }})">

        {{-- ── Progression (auto-refresh si en cours) ── --}}
        @if(! $job->status->isTerminal())
        <div class="col-12">
            <div class="sig-card border-primary">
                <div class="sig-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-semibold" style="font-size:13px;">
                            <i class="bi bi-arrow-repeat me-1 text-primary" x-show="!isTerminal" style="animation:spin 1s linear infinite;"></i>
                            Progression en temps réel
                        </div>
                        <span class="fw-bold" x-text="progressPct + '%'">{{ $job->progress_pct }}%</span>
                    </div>
                    <div class="progress mb-2" style="height:12px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                             :class="'bg-' + statusColor"
                             :style="'width:' + progressPct + '%'"></div>
                    </div>
                    <div class="row text-center" style="font-size:12px;">
                        <div class="col-4">
                            <div class="fw-bold text-success" x-text="imported">{{ $job->imported_features }}</div>
                            <div class="text-muted">Importés</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-danger" x-text="failed">{{ $job->failed_features }}</div>
                            <div class="text-muted">Échoués</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold" x-text="total">{{ $job->total_features }}</div>
                            <div class="text-muted">Total</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ── Colonne principale ── --}}
        <div class="col-lg-8">

            {{-- Résultat (si terminé) --}}
            @if($job->status->isTerminal())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-bar-chart-line me-2 text-ceeac"></i>Résultat de l'import</h6>
                </div>
                <div class="sig-card-body">
                    <div class="row g-3 text-center">
                        <div class="col-3">
                            <div class="p-3 rounded" style="background:#f0fdf4;">
                                <div class="fs-3 fw-bold text-success">{{ number_format($job->imported_features) }}</div>
                                <div class="text-muted" style="font-size:12px;">Importés</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 rounded" style="background:#fef2f2;">
                                <div class="fs-3 fw-bold text-danger">{{ number_format($job->failed_features) }}</div>
                                <div class="text-muted" style="font-size:12px;">Échoués</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 rounded" style="background:#fffbeb;">
                                <div class="fs-3 fw-bold text-warning">{{ number_format($job->skipped_features) }}</div>
                                <div class="text-muted" style="font-size:12px;">Ignorés</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 rounded" style="background:#eff6ff;">
                                <div class="fs-3 fw-bold text-primary">{{ number_format($job->total_features) }}</div>
                                <div class="text-muted" style="font-size:12px;">Total détecté</div>
                            </div>
                        </div>
                    </div>

                    @if($job->error_message)
                    <div class="alert alert-danger mt-3 mb-0">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        <strong>Erreur :</strong> {{ $job->error_message }}
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Erreurs par ligne --}}
            @if($job->errors && count($job->errors) > 0)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Erreurs détectées ({{ count($job->errors) }})
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <div style="max-height:300px;overflow-y:auto;">
                        <ul class="list-group list-group-flush">
                            @foreach($job->errors as $err)
                            <li class="list-group-item px-4 py-2" style="font-size:12px;font-family:monospace;">
                                <i class="bi bi-x-circle text-danger me-2"></i>{{ $err }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            {{-- Paramètres de l'import --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-gear me-2 text-ceeac"></i>Paramètres</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                            <tr>
                                <th class="ps-4 fw-normal text-muted" style="width:220px;">Format source</th>
                                <td><code>{{ $job->format_label }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Fichier</th>
                                <td>{{ $job->source_file_name ?? '—' }}
                                    @if($job->file_size_human)
                                        <span class="text-muted">({{ $job->file_size_human }})</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Couche SIG cible</th>
                                <td>
                                    @if($job->layer)
                                        <a href="{{ route('layers.show', $job->layer) }}">{{ $job->layer->name }}</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Table PostGIS</th>
                                <td><code>{{ $job->target_table ?? 'import_' . $job->id }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">EPSG source</th>
                                <td><code>{{ $job->srid }}</code></td>
                            </tr>
                            @if($job->source_format === 'csv')
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Colonne longitude</th>
                                <td><code>{{ $job->csv_lon_column }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Colonne latitude</th>
                                <td><code>{{ $job->csv_lat_column }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Délimiteur</th>
                                <td><code>{{ $job->csv_delimiter }}</code></td>
                            </tr>
                            @endif
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Lancé par</th>
                                <td>{{ $job->user?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Créé le</th>
                                <td>{{ $job->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            @if($job->started_at)
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Démarré</th>
                                <td>{{ $job->started_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            @endif
                            @if($job->completed_at)
                            <tr>
                                <th class="ps-4 fw-normal text-muted">Terminé</th>
                                <td>{{ $job->completed_at->format('d/m/Y H:i:s') }}
                                    <span class="text-muted">(durée : {{ $job->duration }})</span>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- ── Colonne latérale ── --}}
        <div class="col-lg-4">

            {{-- Statut --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Statut</h6>
                </div>
                <div class="sig-card-body text-center">
                    <span class="badge bg-{{ $job->status->color() }}" style="font-size:16px;padding:10px 20px;">
                        <i class="bi {{ $job->status->icon() }} me-2"></i>{{ $job->status->label() }}
                    </span>
                    @if(! $job->status->isTerminal())
                    <div class="mt-3 text-muted" style="font-size:12px;">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        Actualisation automatique toutes les 3 secondes
                    </div>
                    @endif
                    @if($job->duration)
                    <div class="mt-2 text-muted" style="font-size:12px;">
                        Durée : <strong>{{ $job->duration }}</strong>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Liens utiles --}}
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-link-45deg me-2 text-ceeac"></i>Liens</h6>
                </div>
                <div class="sig-card-body d-flex flex-column gap-2">
                    @if($job->layer)
                    <a href="{{ route('layers.show', $job->layer) }}" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-layers me-1"></i>Voir la couche SIG
                    </a>
                    @endif
                    <a href="{{ route('imports.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                    </a>
                    @can('create', App\Models\ImportJob::class)
                    <a href="{{ route('imports.create') }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-plus-circle me-1"></i>Nouvel import
                    </a>
                    @endcan
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
    function importStatus(jobId, isTerminalInit) {
        return {
            isTerminal: isTerminalInit,
            progressPct: {{ $job->progress_pct }},
            imported: {{ $job->imported_features }},
            failed: {{ $job->failed_features }},
            total: {{ $job->total_features }},
            statusColor: '{{ $job->status->color() }}',

            init() {
                if (! this.isTerminal) {
                    this.poll();
                }
            },

            poll() {
                setTimeout(() => {
                    fetch('/imports/' + jobId + '/status')
                        .then(r => r.json())
                        .then(data => {
                            this.progressPct = data.progress_pct;
                            this.imported    = data.imported_features;
                            this.failed      = data.failed_features;
                            this.total       = data.total_features;
                            this.statusColor = data.status_color;
                            this.isTerminal  = data.is_terminal;

                            if (data.is_terminal) {
                                window.location.reload();
                            } else {
                                this.poll();
                            }
                        })
                        .catch(() => {
                            if (! this.isTerminal) this.poll();
                        });
                }, 3000);
            }
        };
    }
    </script>
    @endpush

    @push('styles')
    <style>
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
    @endpush

</x-app-layout>
