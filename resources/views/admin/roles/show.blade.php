<x-app-layout>
    @php $title = 'Rôle : ' . $role->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Rôles', 'url' => route('admin.roles.index')],
        ['label' => $role->name],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-shield-lock-fill me-2 text-ceeac"></i>Rôle : {{ $role->name }}
            </h1>
            <p class="sig-page-subtitle">
                {{ $role->permissions->count() }} permissions · {{ $users->count() }} utilisateur(s)
            </p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Permissions par groupe --}}
            <div class="sig-card mb-4">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-key me-2 text-ceeac"></i>Permissions</h6>
                </div>
                @if($role->name !== 'super-admin')
                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf @method('PUT')
                @endif
                <div class="sig-card-body">
                    @php
                    // Regrouper par ressource (dernier mot après le tiret)
                    $allPerms = \Spatie\Permission\Models\Permission::orderBy('name')->get();
                    $grouped  = $allPerms->groupBy(function ($p) {
                        $parts = explode('-', $p->name);
                        return array_pop($parts);
                    })->sortKeys();
                    @endphp

                    <div class="row g-3">
                        @foreach($grouped as $resource => $perms)
                        <div class="col-12">
                            <div class="fw-semibold text-uppercase mb-2"
                                 style="font-size:11px;letter-spacing:1px;color:#6b7280;border-bottom:1px solid #e5e7eb;padding-bottom:4px;">
                                {{ $resource }}
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($perms as $perm)
                                @php $has = $role->hasPermissionTo($perm->name); @endphp
                                @if($role->name === 'super-admin')
                                    <span class="badge bg-success" style="font-size:11px;font-family:monospace;">
                                        <i class="bi bi-check me-1"></i>{{ $perm->name }}
                                    </span>
                                @else
                                    <label class="badge {{ $has ? 'bg-success' : 'bg-light text-dark border' }}"
                                           style="font-size:11px;font-family:monospace;cursor:pointer;user-select:none;">
                                        <input type="checkbox" name="permissions[]"
                                               value="{{ $perm->name }}"
                                               @checked($has)
                                               class="d-none"
                                               onchange="this.closest('label').classList.toggle('bg-success', this.checked);
                                                         this.closest('label').classList.toggle('bg-light', !this.checked);
                                                         this.closest('label').classList.toggle('text-dark', !this.checked);
                                                         this.closest('label').classList.toggle('border', !this.checked);">
                                        {{ $perm->name }}
                                    </label>
                                @endif
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($role->name !== 'super-admin')
                    <div class="mt-4">
                        <button type="submit" class="btn-ceeac">
                            <i class="bi bi-save me-1"></i> Enregistrer les permissions
                        </button>
                    </div>
                    @endif
                </div>
                @if($role->name !== 'super-admin')
                </form>
                @endif
            </div>

        </div>

        <div class="col-lg-4">

            {{-- Utilisateurs avec ce rôle --}}
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title">
                        <i class="bi bi-people me-2 text-ceeac"></i>
                        Utilisateurs ({{ $users->count() }})
                    </h6>
                </div>
                @if($users->isEmpty())
                <div class="sig-card-body text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-people fs-2 d-block mb-2 opacity-25"></i>
                    Aucun utilisateur avec ce rôle
                </div>
                @else
                <div class="sig-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($users as $u)
                        <li class="list-group-item px-4 py-2 d-flex align-items-center gap-2" style="font-size:13px;">
                            <div class="sig-user-avatar" style="width:30px;height:30px;font-size:11px;flex-shrink:0;">
                                {{ $u->initials }}
                            </div>
                            <div>
                                <a href="{{ route('admin.users.show', $u) }}" class="fw-semibold text-decoration-none" style="color:var(--ceeac-blue-dark);">
                                    {{ $u->name }}
                                </a>
                                @if($u->organisation)
                                <div class="text-muted" style="font-size:11px;">{{ $u->organisation->acronym ?? $u->organisation->name }}</div>
                                @endif
                            </div>
                            @if(!$u->is_active)
                            <span class="ms-auto badge bg-secondary">Inactif</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
