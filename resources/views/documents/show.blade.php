<x-app-layout>
    @php
    $title = $document->title;
    $accessTypes = [
        'open'         => ['label' => 'Ouvert',       'color' => 'success', 'icon' => 'bi-unlock'],
        'restricted'   => ['label' => 'Restreint',    'color' => 'warning', 'icon' => 'bi-lock'],
        'confidential' => ['label' => 'Confidentiel', 'color' => 'danger',  'icon' => 'bi-shield-lock'],
    ];
    $types = [
        'report' => 'Rapport', 'map' => 'Carte', 'protocol' => 'Protocole',
        'standard' => 'Standard / Norme', 'guide' => 'Guide / Manuel',
        'technical_note' => 'Note technique', 'dataset_doc' => 'Documentation de données',
        'legal' => 'Document juridique', 'presentation' => 'Présentation', 'other' => 'Autre',
    ];
    $at = $accessTypes[$document->access_type] ?? ['label' => $document->access_type, 'color' => 'secondary', 'icon' => 'bi-lock'];
    @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Documents', 'url' => route('documents.index')],
        ['label' => Str::limit($document->title, 40)],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-{{ $document->statusColor() }} fs-6">
                    <i class="bi {{ $document->statusIcon() }} me-1"></i>{{ $document->statusLabel() }}
                </span>
                <span class="badge bg-{{ $at['color'] }}">
                    <i class="bi {{ $at['icon'] }} me-1"></i>{{ $at['label'] }}
                </span>
                <span class="badge bg-light text-dark border">{{ $types[$document->type] ?? $document->type }}</span>
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-file-earmark-fill me-2 text-ceeac"></i>{{ $document->title }}
            </h1>
            @if($document->reference)
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $document->reference }}</p>
            @endif
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @can('download', $document)
            @if($document->file_path)
            <a href="{{ route('documents.download', $document) }}" class="btn-ceeac">
                <i class="bi bi-download"></i> Télécharger
            </a>
            @endif
            @endcan
            @can('update', $document)
            <a href="{{ route('documents.edit', $document) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('delete', $document)
            <form method="POST" action="{{ route('documents.destroy', $document) }}"
                  onsubmit="return confirm('Supprimer ce document définitivement ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            @if($document->description)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-text me-2 text-ceeac"></i>Résumé</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $document->description }}</p>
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
                            <th class="ps-4 text-muted fw-normal" style="width:180px;">Type</th>
                            <td>{{ $types[$document->type] ?? $document->type }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Auteur(s)</th>
                            <td>{{ $document->author ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Date du document</th>
                            <td>{{ $document->document_date?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Langue</th>
                            <td>{{ strtoupper($document->language) }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Domaine</th>
                            <td>{{ $document->domain?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation</th>
                            <td>{{ $document->organisation?->display_name ?? '—' }}</td>
                        </tr>
                        @if($document->project)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Projet</th>
                            <td>
                                <a href="{{ route('projects.show', $document->project) }}">
                                    {{ $document->project->title }}
                                </a>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Ajouté par</th>
                            <td>{{ $document->uploadedBy?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Téléchargements</th>
                            <td>{{ number_format($document->download_count, 0, ',', ' ') }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            @if($document->file_name)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-paperclip me-2 text-ceeac"></i>Fichier joint</h6>
                </div>
                <div class="sig-card-body d-flex align-items-center gap-3">
                    <div class="sig-stat-icon sig-stat-icon-blue flex-shrink-0" style="width:48px;height:48px;font-size:22px;">
                        <i class="bi bi-file-earmark-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:14px;">{{ $document->file_name }}</div>
                        <div class="text-muted" style="font-size:12px;">
                            {{ $document->file_size_label }}
                            @if($document->file_mime)
                                · <code>{{ $document->file_mime }}</code>
                            @endif
                        </div>
                    </div>
                    @can('download', $document)
                    <a href="{{ route('documents.download', $document) }}" class="btn-ceeac flex-shrink-0">
                        <i class="bi bi-download me-1"></i> Télécharger
                    </a>
                    @endcan
                </div>
            </div>
            @endif

            @if($document->countries->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($document->countries as $country)
                        <span class="badge bg-light text-dark border fs-6">{{ $country->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Historique workflow --}}
            @if($document->workflowHistory->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-clock-history me-2 text-ceeac"></i>Historique</h6>
                </div>
                <div class="sig-card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($document->workflowHistory as $history)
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

        <div class="col-lg-4">

            @can('transition', $document)
            @php $transitions = $document->allowedTransitions(); @endphp
            @if(count($transitions))
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-arrow-left-right me-2 text-ceeac"></i>Changer le statut</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('documents.transition', $document) }}">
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
                                      style="font-size:13px;" placeholder="Motif…"></textarea>
                        </div>
                        <button type="submit" class="btn-ceeac w-100">
                            <i class="bi bi-arrow-left-right"></i> Valider
                        </button>
                    </form>
                </div>
            </div>
            @endif
            @endcan

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Infos</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-column gap-2" style="font-size:13px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Version</span>
                            <span class="fw-bold">v{{ $document->version }}</span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Ajouté le</span>
                            <span>{{ $document->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Modifié</span>
                            <span>{{ $document->updated_at->diffForHumans() }}</span>
                        </div>
                        @if($document->validated_at)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Validé le</span>
                            <span>{{ $document->validated_at->format('d/m/Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-body d-flex flex-column gap-2">
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    @can('update', $document)
                    <a href="{{ route('documents.edit', $document) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @endcan
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
