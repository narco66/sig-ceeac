<x-app-layout>
    @php $title = $user->full_name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Utilisateurs', 'url' => route('admin.users.index')],
        ['label' => $user->full_name],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                @if($user->is_active)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Actif</span>
                @else
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Inactif</span>
                @endif
                @foreach($user->getRoleNames() as $role)
                    <span class="badge bg-primary">{{ $role }}</span>
                @endforeach
            </div>
            <h1 class="sig-page-title">
                <i class="bi bi-person-fill me-2 text-ceeac"></i>{{ $user->full_name }}
            </h1>
            <p class="sig-page-subtitle">{{ $user->email }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-ceeac-outline">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                @csrf @method('PATCH')
                <button class="btn btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                    <i class="bi bi-{{ $user->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                    {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-card-list me-2 text-ceeac"></i>Informations</h6>
                </div>
                <div class="sig-card-body p-0">
                    <table class="table table-sm mb-0" style="font-size:13px;">
                        <tbody>
                        <tr>
                            <th class="ps-4 text-muted fw-normal" style="width:180px;">Prénom</th>
                            <td>{{ $user->first_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Nom</th>
                            <td>{{ $user->last_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Email</th>
                            <td>{{ $user->email }}
                                @if($user->email_verified_at)
                                <span class="badge bg-success ms-1" style="font-size:10px;">Vérifié</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Téléphone</th>
                            <td>{{ $user->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Fonction</th>
                            <td>{{ $user->job_title ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Organisation</th>
                            <td>{{ $user->organisation?->display_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Pays</th>
                            <td>{{ $user->country?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Langue</th>
                            <td>{{ strtoupper($user->preferred_language) }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Dernière connexion</th>
                            <td>{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Jamais' }}</td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted fw-normal">Compte créé</th>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Permissions --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-key me-2 text-ceeac"></i>
                        Permissions ({{ $user->getAllPermissions()->count() }})
                    </h6>
                </div>
                <div class="sig-card-body">
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($user->getAllPermissions()->sortBy('name') as $perm)
                        <span class="badge bg-light text-dark border" style="font-size:10px;font-family:monospace;">
                            {{ $perm->name }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Activité récente --}}
            @if($audits->isNotEmpty())
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-clock-history me-2 text-ceeac"></i>Activité récente</h6>
                </div>
                <div class="sig-card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($audits as $audit)
                        <div class="list-group-item px-4 py-2" style="font-size:12px;">
                            <div class="d-flex justify-content-between">
                                <span>
                                    <span class="badge bg-{{ match($audit->event) { 'created' => 'success', 'updated' => 'primary', 'deleted' => 'danger', default => 'secondary' } }} me-2">
                                        {{ $audit->event }}
                                    </span>
                                    <code style="font-size:11px;">{{ class_basename($audit->auditable_type) }}</code>
                                    #{{ $audit->auditable_id }}
                                </span>
                                <span class="text-muted">{{ $audit->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>

        <div class="col-lg-4">

            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-shield me-2 text-ceeac"></i>Rôle attribué</h6>
                </div>
                <div class="sig-card-body">
                    @forelse($user->getRoleNames() as $role)
                    @php
                    $color = match($role) {
                        'super-admin' => 'danger', 'admin' => 'warning',
                        'validator' => 'success', 'contributor' => 'primary',
                        'reader' => 'info', default => 'secondary'
                    };
                    @endphp
                    <div class="d-flex align-items-center gap-2 p-3 border rounded bg-light">
                        <i class="bi bi-shield-fill-check text-{{ $color }} fs-4"></i>
                        <div>
                            <div class="fw-bold">{{ $role }}</div>
                            <div class="text-muted" style="font-size:11px;">
                                {{ $user->getAllPermissions()->count() }} permissions
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted mb-0" style="font-size:13px;">Aucun rôle attribué</p>
                    @endforelse
                </div>
            </div>

            <div class="sig-card">
                <div class="sig-card-body d-flex flex-column gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                    </a>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-ceeac w-100 text-center" style="font-size:13px;">
                        <i class="bi bi-pencil me-1"></i> Modifier
                    </a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur définitivement ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Supprimer
                        </button>
                    </form>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
