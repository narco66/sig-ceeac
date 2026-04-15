<x-app-layout>
    @php
    $title = $organisation->name;
    $types = [
        'international' => 'International',
        'regional'      => 'Régional',
        'national'      => 'National',
        'government'    => 'Gouvernemental',
        'ngo'           => 'ONG',
        'academic'      => 'Académique / Recherche',
        'private'       => 'Privé',
        'other'         => 'Autre',
    ];
    @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Organisations', 'url' => route('organisations.index')],
        ['label' => $organisation->name],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                @if($organisation->is_active)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
                <span class="badge bg-light text-dark border">{{ $types[$organisation->type] ?? $organisation->type }}</span>
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-building me-2 text-ceeac"></i>{{ $organisation->name }}
            </h1>
            @if($organisation->acronym)
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $organisation->acronym }}</p>
            @endif
        </div>
        <div class="d-flex gap-2">
            @can('update', $organisation)
            <a href="{{ route('organisations.edit', $organisation) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('delete', $organisation)
            <form method="POST" action="{{ route('organisations.destroy', $organisation) }}"
                  onsubmit="return confirm('Supprimer cette organisation ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            @if($organisation->description)
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-file-text me-2 text-ceeac"></i>Description</h6>
                </div>
                <div class="sig-card-body">
                    <p class="mb-0" style="font-size:14px;line-height:1.7;">{{ $organisation->description }}</p>
                </div>
            </div>
            @endif

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-card-list me-2 text-ceeac"></i>Informations</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                        <tr>
                            <th class="ps-4 text-muted fw-normal" style="width:180px;">Type</th>
                            <td>{{ $types[$organisation->type] ?? $organisation->type }}</td>
                        </tr>
                        @if($organisation->parent)
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation parente</th>
                            <td>
                                <a href="{{ route('organisations.show', $organisation->parent) }}">
                                    {{ $organisation->parent->display_name }}
                                </a>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Pays</th>
                            <td>{{ $organisation->country?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Ville</th>
                            <td>{{ $organisation->city ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Adresse</th>
                            <td>{{ $organisation->address ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Email</th>
                            <td>{{ $organisation->email ? '<a href="mailto:'.$organisation->email.'">'.$organisation->email.'</a>' : '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Téléphone</th>
                            <td>{{ $organisation->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Site web</th>
                            <td>
                                @if($organisation->website)
                                <a href="{{ $organisation->website }}" target="_blank" rel="noopener">
                                    {{ $organisation->website }}
                                </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Sous-organisations --}}
            @if($organisation->children->isNotEmpty())
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-diagram-2 me-2 text-ceeac"></i>
                        Sous-organisations ({{ $organisation->children->count() }})
                    </h6>
                </div>
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush" style="font-size:13px;">
                        @foreach($organisation->children as $child)
                        <li class="list-group-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('organisations.show', $child) }}" class="fw-semibold">
                                    {{ $child->name }}
                                </a>
                                @if($child->acronym)
                                <span class="text-muted ms-1">({{ $child->acronym }})</span>
                                @endif
                            </div>
                            @if(!$child->is_active)
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

        </div>

        <div class="col-lg-4">
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Résumé</h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-column gap-2" style="font-size:13px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Membres du personnel</span>
                            <span class="fw-bold">{{ $organisation->users->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Départements</span>
                            <span class="fw-bold">{{ $organisation->departments->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Sous-organisations</span>
                            <span class="fw-bold">{{ $organisation->children->count() }}</span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Créée le</span>
                            <span>{{ $organisation->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Modifiée</span>
                            <span>{{ $organisation->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-body d-flex flex-column gap-2">
                    <a href="{{ route('organisations.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    @can('update', $organisation)
                    <a href="{{ route('organisations.edit', $organisation) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
