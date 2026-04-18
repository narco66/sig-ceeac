<x-app-layout>
    @php
    $title = $dataset->title;
    $accessTypes = [
        'open'         => ['label' => 'Ouvert',       'color' => 'success', 'icon' => 'bi-unlock'],
        'restricted'   => ['label' => 'Restreint',    'color' => 'warning', 'icon' => 'bi-lock'],
        'confidential' => ['label' => 'Confidentiel', 'color' => 'danger',  'icon' => 'bi-shield-lock'],
    ];
    $at = $accessTypes[$dataset->access_type] ?? ['label' => $dataset->access_type, 'color' => 'secondary', 'icon' => 'bi-lock'];
    @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Jeux de données', 'url' => route('datasets.index')],
        ['label' => $dataset->title],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-{{ $dataset->statusColor() }} fs-6">
                    <i class="bi {{ $dataset->statusIcon() }} me-1"></i>{{ $dataset->statusLabel() }}
                </span>
                <span class="badge bg-{{ $at['color'] }}">
                    <i class="bi {{ $at['icon'] }} me-1"></i>{{ $at['label'] }}
                </span>
                <span class="badge bg-light text-dark border" style="font-family:monospace;font-size:10px;">
                    {{ strtoupper($dataset->format) }}
                </span>
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-database-fill me-2 text-ceeac"></i>{{ $dataset->title }}
            </h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $dataset->code }} — v{{ $dataset->version }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if($dataset->hasFile())
            <a href="{{ route('datasets.download', $dataset) }}" class="btn-ceeac">
                <i class="bi bi-download"></i> Télécharger
                @if($dataset->file_size_human)
                <span class="badge bg-white text-dark ms-1" style="font-size:10px;">{{ $dataset->file_size_human }}</span>
                @endif
            </a>
            @endif
            @can('update', $dataset)
            <a href="{{ route('datasets.edit', $dataset) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('delete', $dataset)
            <form method="POST" action="{{ route('datasets.destroy', $dataset) }}"
                  onsubmit="return confirm('Supprimer ce jeu de données ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
            @endcan
        </div>
    </div>

    <div class="row g-4">

        {{-- ── Colonne principale ── --}}
        <div class="col-lg-8">

            @if($dataset->description)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-text me-2 text-ceeac"></i>Description</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $dataset->description }}</p>
                </div>
            </div>
            @endif

            {{-- Mots-clés --}}
            @if($dataset->keywords)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Mots-clés</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($dataset->keywords as $kw)
                        <span class="badge bg-light text-dark border px-3 py-2" style="font-size:12px;">{{ $kw }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Généalogie & Qualité --}}
            @if($dataset->lineage || $dataset->data_quality)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-journal-text me-2 text-ceeac"></i>Qualité & Provenance</h6>
                </div>
                <div class="sig-card-body d-flex flex-column gap-3">
                    @if($dataset->lineage)
                    <div>
                        <div class="fw-semibold mb-1" style="font-size:13px;">Généalogie / Provenance</div>
                        <p class="mb-0 text-muted" style="font-size:13px;line-height:1.7;">{{ $dataset->lineage }}</p>
                    </div>
                    @endif
                    @if($dataset->data_quality)
                    <div>
                        <div class="fw-semibold mb-1" style="font-size:13px;">Qualité des données</div>
                        <p class="mb-0 text-muted" style="font-size:13px;line-height:1.7;">{{ $dataset->data_quality }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-card-list me-2 text-ceeac"></i>Métadonnées</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                        <tr>
                            <th class="ps-4 text-muted fw-normal" style="width:200px;">Catégorie</th>
                            <td>{{ $dataset->category?->name ?? '—' }}</td>
                        </tr>
                        @if($dataset->category?->domain)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Domaine thématique</th>
                            <td>{{ $dataset->category->domain->name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Format</th>
                            <td><code>{{ strtoupper($dataset->format) }}</code></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation</th>
                            <td>{{ $dataset->organisation?->display_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation source</th>
                            <td>{{ $dataset->source_organisation ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Niveau de sensibilité</th>
                            <td>{{ $dataset->sensitivityLevel?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Licence</th>
                            <td>{{ $dataset->license ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Langue</th>
                            <td>{{ strtoupper($dataset->language) }}</td>
                        </tr>
                        @if($dataset->spatial_resolution_m)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Résolution spatiale</th>
                            <td>{{ number_format($dataset->spatial_resolution_m, 2) }} m</td>
                        </tr>
                        @endif
                        @if($dataset->data_start_date || $dataset->data_end_date)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Couverture temporelle</th>
                            <td>
                                {{ $dataset->data_start_date?->format('d/m/Y') ?? '?' }}
                                →
                                {{ $dataset->data_end_date?->format('d/m/Y') ?? '?' }}
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Propriétaire</th>
                            <td>{{ $dataset->owner?->name ?? '—' }}</td>
                        </tr>
                        @if($dataset->publication_date)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Date de publication</th>
                            <td>{{ $dataset->publication_date->format('d/m/Y') }}</td>
                        </tr>
                        @endif
                        @if($dataset->feature_count)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Nb. d'entités</th>
                            <td>{{ number_format($dataset->feature_count, 0, ',', ' ') }}</td>
                        </tr>
                        @endif
                        @if($dataset->bbox_min_x !== null)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Étendue spatiale</th>
                            <td style="font-family:monospace;font-size:12px;">
                                [{{ $dataset->bbox_min_x }}, {{ $dataset->bbox_min_y }}] →
                                [{{ $dataset->bbox_max_x }}, {{ $dataset->bbox_max_y }}]
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Téléchargements</th>
                            <td>{{ number_format($dataset->download_count, 0, ',', ' ') }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pays membres --}}
            @if($dataset->countries->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($dataset->countries as $country)
                        <span class="badge bg-light text-dark border fs-6">{{ $country->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Couches SIG liées --}}
            @if($dataset->layers->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-layers me-2 text-ceeac"></i>
                        Couches SIG associées ({{ $dataset->layers->count() }})
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="font-size:13px;">
                        @foreach($dataset->layers as $layer)
                        <li class="list-group-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('layers.show', $layer) }}" class="fw-semibold">
                                    {{ $layer->name }}
                                </a>
                                <span class="text-muted ms-2" style="font-size:11px;font-family:monospace;">{{ $layer->code }}</span>
                            </div>
                            <span class="badge bg-{{ $layer->statusColor() }}">{{ $layer->statusLabel() }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Historique workflow --}}
            @if($dataset->workflowHistory->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-clock-history me-2 text-ceeac"></i>Historique du workflow</h6>
                </div>
                <div class="sig-card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($dataset->workflowHistory as $history)
                        @php
                            $from = is_string($history->from_status) ? App\Enums\WorkflowStatus::tryFrom($history->from_status) : null;
                            $to   = is_string($history->to_status) ? App\Enums\WorkflowStatus::tryFrom($history->to_status) : null;
                        @endphp
                        <div class="list-group-item px-4 py-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                @if($from)
                                <span class="badge bg-{{ $from->color() }}">{{ $from->label() }}</span>
                                @else
                                <span class="badge bg-secondary">Initial</span>
                                @endif
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="badge bg-{{ $to?->color() ?? 'secondary' }}">{{ $to?->label() ?? ($history->to_status ?: 'Inconnu') }}</span>
                                <span class="ms-auto text-muted" style="font-size:11px;">
                                    {{ $history->transitioned_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <div style="font-size:12px;color:#6b7280;">
                                Par <strong>{{ $history->user?->name ?? 'Système' }}</strong>
                                @if($history->comment) — {{ $history->comment }} @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Colonne latérale ── --}}
        <div class="col-lg-4">

            {{-- Transition workflow --}}
            @can('transition', $dataset)
            @php $transitions = $dataset->allowedTransitions(); @endphp
            @if(count($transitions))
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-arrow-left-right me-2 text-ceeac"></i>Changer le statut</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('datasets.transition', $dataset) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">Nouveau statut</label>
                            <select name="transition" class="form-select">
                                @foreach($transitions as $st)
                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">Commentaire</label>
                            <textarea name="comment" class="form-control" rows="2"
                                      placeholder="Motif…" style="font-size:13px;"></textarea>
                        </div>
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-arrow-left-right"></i> Valider
                        </button>
                    </form>
                </div>
            </div>
            @endif
            @endcan

            {{-- Infos rapides --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Infos rapides</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-column gap-2" style="font-size:13px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Version</span>
                            <span class="fw-bold">v{{ $dataset->version }}</span>
                        </div>
                        @if($dataset->file_size_bytes)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Taille</span>
                            <span>{{ number_format($dataset->file_size_bytes / 1024 / 1024, 2) }} MB</span>
                        </div>
                        @endif
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Créé le</span>
                            <span>{{ $dataset->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Modifié</span>
                            <span>{{ $dataset->updated_at->diffForHumans() }}</span>
                        </div>
                        @if($dataset->validated_at)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Validé le</span>
                            <span>{{ $dataset->validated_at->format('d/m/Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-body d-flex flex-column gap-2">
                    <a href="{{ route('datasets.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    @can('update', $dataset)
                    <a href="{{ route('datasets.edit', $dataset) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @endcan
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
