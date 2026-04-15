<x-app-layout>
    @php $title = 'Utilisateurs'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Administration'],
        ['label' => 'Utilisateurs'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-people-fill me-2 text-ceeac"></i>Gestion des utilisateurs
            </h1>
            <p class="sig-page-subtitle">Comptes, rôles et accès à la plateforme SIG-CEEAC</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-ceeac">
            <i class="bi bi-person-plus-fill"></i> Nouvel utilisateur
        </a>
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" style="font-size:12px;">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, email, fonction…" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Rôle</label>
                    <select name="role" class="form-select">
                        <option value="">Tous</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="inactive" value="1"
                               id="inactive" @checked(request('inactive'))>
                        <label class="form-check-label" for="inactive" style="font-size:13px;">
                            Inactifs seulement
                        </label>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-table me-2 text-ceeac"></i>
                {{ $users->total() }} utilisateur{{ $users->total() > 1 ? 's' : '' }}
            </h6>
            <span class="text-muted" style="font-size:12px;">Page {{ $users->currentPage() }}/{{ $users->lastPage() }}</span>
        </div>

        @if($users->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
            <p class="fw-semibold mb-0">Aucun utilisateur trouvé</p>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Rôle</th>
                        <th>Organisation</th>
                        <th>Dernière connexion</th>
                        <th>Statut</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="sig-user-avatar" style="width:34px;height:34px;font-size:12px;flex-shrink:0;">
                                    {{ $user->initials }}
                                </div>
                                <div>
                                    <div class="fw-bold" style="color:var(--ceeac-blue-dark);">{{ $user->full_name }}</div>
                                    <div class="text-muted" style="font-size:11px;">{{ $user->email }}</div>
                                    @if($user->job_title)
                                    <div class="text-muted" style="font-size:11px;">{{ $user->job_title }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @foreach($user->getRoleNames() as $role)
                            <span class="badge bg-primary">{{ $role }}</span>
                            @endforeach
                        </td>
                        <td class="text-muted">{{ $user->organisation?->acronym ?? $user->organisation?->name ?? '—' }}</td>
                        <td class="text-muted">
                            {{ $user->last_login_at?->diffForHumans() ?? 'Jamais' }}
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Actif</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Inactif</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="btn btn-sm btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary ms-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                  class="d-inline ms-1">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}"
                                        title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="bi bi-{{ $user->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  class="d-inline ms-1"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $users->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
