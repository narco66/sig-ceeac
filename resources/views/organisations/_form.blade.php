<div class="row g-4">
    <div class="col-lg-8">

        {{-- Identité --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-building me-2 text-ceeac"></i>Identité</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $organisation?->name) }}"
                               placeholder="Commission Économique des États de l'Afrique Centrale">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sigle / Acronyme</label>
                        <input type="text" name="acronym"
                               class="form-control @error('acronym') is-invalid @enderror"
                               value="{{ old('acronym', $organisation?->acronym) }}"
                               placeholder="CEEAC" style="font-family:monospace;" maxlength="20">
                        @error('acronym')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($types as $val => $label)
                                <option value="{{ $val }}" @selected(old('type', $organisation?->type) === $val)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organisation parente</label>
                        <select name="parent_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($parents as $p)
                                <option value="{{ $p->id }}"
                                    @selected(old('parent_id', $organisation?->parent_id) == $p->id)>
                                    {{ $p->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Mission, objectifs, rôle dans la région…">{{ old('description', $organisation?->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact & Localisation --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-geo-alt me-2 text-ceeac"></i>Contact & Localisation</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pays membre</label>
                        <select name="country_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}"
                                    @selected(old('country_id', $organisation?->country_id) == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ville</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city', $organisation?->city) }}" placeholder="Libreville">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ old('address', $organisation?->address) }}"
                               placeholder="Boulevard de l'Indépendance, BP 2112">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $organisation?->email) }}"
                               placeholder="contact@ceeac-eccas.org">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $organisation?->phone) }}"
                               placeholder="+241 1 44 47 31">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Site web</label>
                        <input type="url" name="website" class="form-control"
                               value="{{ old('website', $organisation?->website) }}"
                               placeholder="https://ceeac-eccas.org">
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- Statut --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-toggles me-2 text-ceeac"></i>Statut</h6>
            </div>
            <div class="sig-card-body">
                <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">Organisation active</div>
                        <div class="text-muted" style="font-size:11px;">Visible dans les listes et formulaires</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_active"
                               value="1" @checked(old('is_active', $organisation?->is_active ?? true))>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="sig-card">
            <div class="sig-card-body d-flex flex-column gap-2">
                <button type="submit" class="btn-ceeac w-100">
                    <i class="bi bi-save"></i>
                    {{ $organisation ? 'Enregistrer' : 'Créer l\'organisation' }}
                </button>
                <a href="{{ $organisation ? route('organisations.show', $organisation) : route('organisations.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i> Annuler
                </a>
            </div>
        </div>

    </div>
</div>
