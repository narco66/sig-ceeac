<x-app-layout>
    @php $title = 'Rôles & Permissions'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Administration'],
        ['label' => 'Rôles & Permissions'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-shield-lock-fill me-2 text-ceeac"></i>Rôles & Permissions
            </h1>
            <p class="sig-page-subtitle">Gestion du contrôle d'accès basé sur les rôles (RBAC)</p>
        </div>
    </div>

    <div class="row g-4">
        @php
        $roleInfo = [
            'super-admin' => ['color' => 'danger',    'icon' => 'bi-shield-fill-exclamation', 'desc' => 'Accès total à toute la plateforme'],
            'admin'       => ['color' => 'warning',   'icon' => 'bi-shield-fill-check',       'desc' => 'Gestion complète de la plateforme'],
            'validator'   => ['color' => 'success',   'icon' => 'bi-shield-fill',             'desc' => 'Valide et publie les données'],
            'contributor' => ['color' => 'primary',   'icon' => 'bi-shield-half',             'desc' => 'Crée et soumet des données'],
            'reader'      => ['color' => 'info',      'icon' => 'bi-shield',                  'desc' => 'Consultation uniquement'],
            'guest'       => ['color' => 'secondary', 'icon' => 'bi-shield',                  'desc' => 'Accès public minimal'],
        ];
        @endphp

        @foreach($roles as $role)
        @php $info = $roleInfo[$role->name] ?? ['color' => 'secondary', 'icon' => 'bi-shield', 'desc' => '']; @endphp
        <div class="col-12 col-md-6 col-xl-4">
            <div class="sig-card h-100" style="border-top:3px solid var(--bs-{{ $info['color'] }}, #6c757d);">
                <div class="sig-card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="sig-stat-icon sig-stat-icon-{{ $info['color'] === 'warning' ? 'gold' : ($info['color'] === 'primary' ? 'blue' : ($info['color'] === 'success' ? 'green' : ($info['color'] === 'info' ? 'teal' : 'red'))) }}"
                             style="width:42px;height:42px;font-size:18px;flex-shrink:0;">
                            <i class="bi {{ $info['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:15px;color:var(--ceeac-blue-dark);">{{ $role->name }}</div>
                            <div class="text-muted" style="font-size:12px;">{{ $info['desc'] }}</div>
                        </div>
                    </div>
                    <div class="row g-2 mb-3" style="font-size:13px;">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded text-center">
                                <div class="fw-bold" style="font-size:18px;color:var(--ceeac-blue);">{{ $role->users_count }}</div>
                                <div class="text-muted" style="font-size:11px;">Utilisateurs</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded text-center">
                                <div class="fw-bold" style="font-size:18px;color:var(--ceeac-blue);">{{ $role->permissions_count }}</div>
                                <div class="text-muted" style="font-size:11px;">Permissions</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.roles.show', $role) }}" class="btn-ceeac-outline w-100 text-center d-block" style="font-size:13px;">
                        <i class="bi bi-eye me-1"></i> Voir les détails
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-app-layout>
