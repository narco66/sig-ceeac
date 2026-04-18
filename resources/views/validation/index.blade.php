<x-app-layout>
@php
    $title = 'File de validation';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'File de validation'],
    ];

    $typeLabels = [
        'all'       => 'Tout',
        'layers'    => 'Couches SIG',
        'datasets'  => 'Datasets',
        'documents' => 'Documents',
    ];
    $typeIcons = [
        'layers'    => 'bi-layers-fill text-primary',
        'datasets'  => 'bi-database-fill text-success',
        'documents' => 'bi-file-earmark-fill text-warning',
    ];
    $statusLabels = [
        'all'          => 'Tous',
        'submitted'    => 'Soumis',
        'under_review' => 'En révision',
    ];
@endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-clipboard2-check-fill me-2 text-ceeac"></i>File de validation
            </h1>
            <p class="sig-page-subtitle">
                Traitez les soumissions en attente — approuvez, rejetez ou démarrez une révision.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($totals['all'] > 0)
            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                <i class="bi bi-clock-history me-1"></i>{{ $totals['all'] }} en attente
            </span>
            @else
            <span class="badge bg-success fs-6 px-3 py-2">
                <i class="bi bi-check-all me-1"></i>File vide
            </span>
            @endif
        </div>
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body py-3">
            <div class="d-flex flex-wrap gap-3 align-items-center">
                {{-- Filtre type --}}
                <div class="d-flex gap-1">
                    @foreach($typeLabels as $key => $label)
                    <a href="{{ route('validation.index', array_merge(request()->query(), ['type' => $key])) }}"
                       class="btn btn-sm {{ $type === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $label }}
                        @if($key !== 'all' && isset($totals[$key]) && $totals[$key] > 0)
                        <span class="badge {{ $type === $key ? 'bg-white text-primary' : 'bg-secondary' }} ms-1" style="font-size:9px;">
                            {{ $totals[$key] }}
                        </span>
                        @endif
                    </a>
                    @endforeach
                </div>

                <div class="vr d-none d-md-block"></div>

                {{-- Filtre statut --}}
                <div class="d-flex gap-1">
                    @foreach($statusLabels as $key => $label)
                    <a href="{{ route('validation.index', array_merge(request()->query(), ['status' => $key])) }}"
                       class="btn btn-sm {{ $status === $key ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Liste vide --}}
    @if($items->isEmpty())
    <div class="sig-card">
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-clipboard2-check fs-1 d-block mb-3 opacity-25"></i>
            <p class="fw-semibold mb-1">Aucune soumission en attente</p>
            <p style="font-size:13px;">
                @if($type !== 'all' || $status !== 'all')
                Essayez d'élargir les filtres.
                @else
                Toutes les soumissions ont été traitées. Bonne validation !
                @endif
            </p>
            @if($type !== 'all' || $status !== 'all')
            <a href="{{ route('validation.index') }}" class="btn-ceeac mt-2">
                <i class="bi bi-x-circle me-1"></i>Réinitialiser les filtres
            </a>
            @endif
        </div>
    </div>

    @else

    {{-- Table de validation --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-check me-2 text-ceeac"></i>
                {{ $items->count() }} soumission{{ $items->count() > 1 ? 's' : '' }} à traiter
            </h6>
            <span class="text-muted" style="font-size:12px;">
                Les plus anciennes en premier
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11px;text-transform:uppercase;color:#6b7280;letter-spacing:.3px;">
                    <tr>
                        <th class="ps-4" style="width:30px;"></th>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Soumis par</th>
                        <th>Statut</th>
                        <th>En attente depuis</th>
                        <th class="pe-4" style="min-width:340px;">Transition</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    @php
                        $sc        = config('sig.workflow.statuses.' . $item['status'], []);
                        $typeKey   = $item['type'];
                        $typeIcon  = $typeIcons[$typeKey] ?? 'bi-circle text-secondary';
                    @endphp
                    <tr x-data="{ open: false }" :class="open ? 'table-light' : ''">
                        {{-- Toggle expand --}}
                        <td class="ps-4">
                            <button type="button" class="btn btn-sm btn-light p-1"
                                    @click="open = !open" :title="open ? 'Fermer' : 'Ouvrir le panneau'">
                                <i class="bi" :class="open ? 'bi-chevron-up' : 'bi-chevron-down'" style="font-size:11px;"></i>
                            </button>
                        </td>

                        {{-- Titre --}}
                        <td>
                            <a href="{{ $item['show_url'] }}" target="_blank"
                               class="fw-semibold text-decoration-none"
                               style="color:var(--ceeac-blue-dark);">
                                {{ Str::limit($item['title'], 55) }}
                                <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size:10px;"></i>
                            </a>
                        </td>

                        {{-- Type --}}
                        <td>
                            <span class="d-flex align-items-center gap-1" style="font-size:12px;">
                                <i class="bi {{ $typeIcon }}" style="font-size:13px;"></i>
                                {{ $typeLabels[$typeKey] ?? $typeKey }}
                            </span>
                            <div class="text-muted" style="font-size:10.5px;">{{ $item['subtitle'] }}</div>
                        </td>

                        {{-- Soumis par --}}
                        <td class="text-muted">{{ $item['owner'] }}</td>

                        {{-- Statut --}}
                        <td>
                            <span class="badge bg-{{ $sc['color'] ?? 'secondary' }}" style="font-size:10px;">
                                {{ $sc['label'] ?? $item['status'] }}
                            </span>
                        </td>

                        {{-- Ancienneté --}}
                        <td class="text-muted" style="font-size:11.5px;"
                            title="{{ $item['updated_at']->format('d/m/Y H:i') }}">
                            {{ $item['updated_at']->diffForHumans() }}
                        </td>

                        {{-- Boutons de transition rapide --}}
                        <td class="pe-4">
                            <div class="d-flex gap-1 flex-wrap">
                                @foreach($item['transitions'] as $target)
                                @php
                                    $tc = config('sig.workflow.statuses.' . $target->value, []);
                                    $btnClass = match($target->value) {
                                        'validated', 'published' => 'btn-outline-success',
                                        'rejected', 'draft'      => 'btn-outline-danger',
                                        'under_review'           => 'btn-outline-primary',
                                        'archived'               => 'btn-outline-secondary',
                                        default                  => 'btn-outline-secondary',
                                    };
                                @endphp
                                <button type="button"
                                        class="btn btn-sm {{ $btnClass }}"
                                        style="font-size:11px;"
                                        @click="open = true"
                                        data-transition="{{ $target->value }}"
                                        data-label="{{ $tc['label'] ?? $target->value }}"
                                        data-form="form-{{ $typeKey }}-{{ $item['id'] }}"
                                        onclick="prefillTransition(this)">
                                    {{ $tc['label'] ?? $target->value }}
                                </button>
                                @endforeach
                            </div>
                        </td>
                    </tr>

                    {{-- Panneau inline de transition --}}
                    <tr x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        style="background:#f8fafc;">
                        <td colspan="7" class="px-4 py-3">
                            <form id="form-{{ $typeKey }}-{{ $item['id'] }}"
                                  method="POST" action="{{ $item['trans_url'] }}">
                                @csrf
                                <input type="hidden" name="transition" id="sel-{{ $typeKey }}-{{ $item['id'] }}">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold mb-1" style="font-size:12px;">Transition vers</label>
                                        <select name="transition" class="form-select form-select-sm"
                                                id="sel-{{ $typeKey }}-{{ $item['id'] }}">
                                            @foreach($item['transitions'] as $target)
                                            @php $tc = config('sig.workflow.statuses.' . $target->value, []); @endphp
                                            <option value="{{ $target->value }}">{{ $tc['label'] ?? $target->value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold mb-1" style="font-size:12px;">
                                            Commentaire
                                            <span class="text-muted fw-normal">(optionnel)</span>
                                        </label>
                                        <input type="text" name="comment" class="form-control form-control-sm"
                                               placeholder="Motif de la décision, remarques…"
                                               id="comment-{{ $typeKey }}-{{ $item['id'] }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn-ceeac w-100" style="font-size:12px;padding:6px 12px;">
                                            <i class="bi bi-arrow-right-circle me-1"></i>Appliquer
                                        </button>
                                    </div>
                                </div>
                                <div class="d-flex gap-3 mt-2" style="font-size:11.5px;">
                                    <a href="{{ $item['show_url'] }}" target="_blank" class="text-muted">
                                        <i class="bi bi-eye me-1"></i>Voir la fiche complète
                                    </a>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @push('scripts')
    <script>
    function prefillTransition(btn) {
        const formId  = btn.dataset.form;
        const val     = btn.dataset.transition;
        const select  = document.querySelector('#' + formId + ' select[name="transition"]');
        if (select) {
            select.value = val;
        }
    }
    </script>
    @endpush

</x-app-layout>
