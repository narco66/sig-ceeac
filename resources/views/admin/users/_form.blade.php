<div class="row g-4">
    <div class="col-lg-8">

        {{-- Identité --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-person me-2 text-ceeac"></i>Identité</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prénom</label>
                        <input type="text" name="first_name" class="form-control"
                               value="{{ old('first_name', $user?->first_name) }}" placeholder="Jean">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" name="last_name" class="form-control"
                               value="{{ old('last_name', $user?->last_name) }}" placeholder="DUPONT">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nom d'affichage <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user?->name) }}" placeholder="Jean DUPONT">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $user?->phone) }}" placeholder="+241 …">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user?->email) }}" placeholder="jean.dupont@sig-ceeac.org">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Langue préférée</label>
                        <select name="preferred_language" class="form-select">
                            @foreach($languages as $code => $label)
                            <option value="{{ $code }}"
                                @selected(old('preferred_language', $user?->preferred_language ?? 'fr') === $code)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Fonction / Titre</label>
                        <input type="text" name="job_title" class="form-control"
                               value="{{ old('job_title', $user?->job_title) }}"
                               placeholder="Analyste SIG, Chef de projet…">
                    </div>
                </div>
            </div>
        </div>

        {{-- Sécurité --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-shield-lock me-2 text-ceeac"></i>Mot de passe</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Mot de passe {{ $user ? '' : '*' }}
                            @if($user)
                            <span class="text-muted" style="font-size:11px;">(laisser vide = inchangé)</span>
                            @else
                            <span class="text-muted" style="font-size:11px;">(laisser vide = généré automatiquement)</span>
                            @endif
                        </label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="{{ $user ? '••••••••' : 'Minimum 8 caractères ou laisser vide' }}">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="{{ $user ? '••••••••' : 'Répéter le mot de passe si saisi' }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Affectation --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-building me-2 text-ceeac"></i>Affectation</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organisation</label>
                        <select name="organisation_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($organisations as $org)
                            <option value="{{ $org->id }}"
                                @selected(old('organisation_id', $user?->organisation_id) == $org->id)>
                                {{ $org->display_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pays</label>
                        <select name="country_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($countries as $c)
                            <option value="{{ $c->id }}"
                                @selected(old('country_id', $user?->country_id) == $c->id)>
                                {{ $c->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- Rôle --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-shield-fill me-2 text-ceeac"></i>Rôle <span class="text-danger">*</span></h6>
            </div>
            <div class="sig-card-body">
                @php $currentRole = old('role', $user?->getRoleNames()->first() ?? ''); @endphp
                <div class="d-flex flex-column gap-2">
                    @foreach($roles as $role)
                    @php
                    $desc = match($role->name) {
                        'super-admin'  => 'Accès total à toute la plateforme',
                        'admin'        => 'Gestion complète sauf super-admin',
                        'validator'    => 'Valide et publie les données',
                        'contributor'  => 'Crée et soumet des données',
                        'reader'       => 'Consultation des données publiées',
                        'guest'        => 'Accès public minimal',
                        default        => ''
                    };
                    $color = match($role->name) {
                        'super-admin' => 'danger',
                        'admin'       => 'warning',
                        'validator'   => 'success',
                        'contributor' => 'primary',
                        'reader'      => 'info',
                        default       => 'secondary'
                    };
                    @endphp
                    <label class="d-flex align-items-start gap-2 p-3 border rounded cursor-pointer
                           {{ $currentRole === $role->name ? 'border-primary bg-light' : '' }}"
                           style="cursor:pointer;">
                        <input type="radio" name="role" value="{{ $role->name }}"
                               @checked($currentRole === $role->name) class="mt-1 flex-shrink-0">
                        <div>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-{{ $color }}">{{ $role->name }}</span>
                            </div>
                            @if($desc)
                            <div class="text-muted mt-1" style="font-size:11px;">{{ $desc }}</div>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('role')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Statut --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-toggles me-2 text-ceeac"></i>Statut</h6>
            </div>
            <div class="sig-card-body">
                <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">Compte actif</div>
                        <div class="text-muted" style="font-size:11px;">L'utilisateur peut se connecter</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_active"
                               value="1" @checked(old('is_active', $user?->is_active ?? true))>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="sig-card">
            <div class="sig-card-body d-flex flex-column gap-2">
                <button type="submit" class="btn-ceeac w-100">
                    <i class="bi bi-save"></i>
                    {{ $user ? 'Enregistrer' : 'Créer l\'utilisateur' }}
                </button>
                <a href="{{ $user ? route('admin.users.show', $user) : route('admin.users.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i> Annuler
                </a>
            </div>
        </div>

    </div>
</div>
