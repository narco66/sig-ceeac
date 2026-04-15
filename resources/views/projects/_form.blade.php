<div class="row g-4">
    <div class="col-lg-8">

        {{-- Identification --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Identification</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $project?->code) }}"
                               placeholder="CEEAC-PRJ-2026-001" style="font-family:monospace;" maxlength="40">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $project?->title) }}"
                               placeholder="Titre complet du projet">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Contexte, enjeux, résultats attendus…">{{ old('description', $project?->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Objectifs</label>
                        <textarea name="objectives" class="form-control" rows="3"
                                  placeholder="Objectifs spécifiques du projet…">{{ old('objectives', $project?->objectives) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Paramètres --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-sliders me-2 text-ceeac"></i>Paramètres</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach($statuses as $val => $info)
                                <option value="{{ $val }}" @selected(old('status', $project?->status ?? 'draft') === $val)>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Priorité <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                            @foreach($priorities as $val => $info)
                                <option value="{{ $val }}" @selected(old('priority', $project?->priority ?? 'medium') === $val)>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organisation</label>
                        <select name="organisation_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($organisations as $org)
                                <option value="{{ $org->id }}"
                                    @selected(old('organisation_id', $project?->organisation_id) == $org->id)>
                                    {{ $org->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Domaine thématique</label>
                        <select name="domain_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($domains as $domain)
                                <option value="{{ $domain->id }}"
                                    @selected(old('domain_id', $project?->domain_id) == $domain->id)>
                                    {{ $domain->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date de début</label>
                        <input type="date" name="start_date" class="form-control"
                               value="{{ old('start_date', $project?->start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date de fin prévue</label>
                        <input type="date" name="end_date"
                               class="form-control @error('end_date') is-invalid @enderror"
                               value="{{ old('end_date', $project?->end_date?->format('Y-m-d')) }}">
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Budget</label>
                        <input type="number" name="budget" class="form-control"
                               value="{{ old('budget', $project?->budget) }}"
                               step="0.01" min="0" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Devise</label>
                        <select name="currency_code" class="form-select">
                            <option value="USD" @selected(old('currency_code', $project?->currency_code ?? 'USD') === 'USD')>USD</option>
                            <option value="EUR" @selected(old('currency_code', $project?->currency_code) === 'EUR')>EUR</option>
                            <option value="XAF" @selected(old('currency_code', $project?->currency_code) === 'XAF')>XAF</option>
                            <option value="AOA" @selected(old('currency_code', $project?->currency_code) === 'AOA')>AOA</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Progression (%)</label>
                        <input type="number" name="progress_percent" class="form-control"
                               value="{{ old('progress_percent', $project?->progress_percent ?? 0) }}"
                               min="0" max="100">
                    </div>
                </div>
            </div>
        </div>

        {{-- Pays membres --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
            </div>
            <div class="sig-card-body">
                @php $selCountries = old('countries', $project?->countries?->pluck('id')->toArray() ?? []); @endphp
                <div class="row g-2">
                    @foreach($countries as $country)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="countries[]" value="{{ $country->id }}"
                                   id="pc-{{ $country->id }}"
                                   @checked(in_array($country->id, $selCountries))>
                            <label class="form-check-label" for="pc-{{ $country->id }}" style="font-size:13px;">
                                {{ $country->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Couches SIG associées --}}
        @if($layers->isNotEmpty())
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-layers me-2 text-ceeac"></i>Couches SIG du projet</h6>
            </div>
            <div class="sig-card-body">
                @php $selLayers = old('layers', $project?->layers?->pluck('id')->toArray() ?? []); @endphp
                <div class="row g-2">
                    @foreach($layers as $layer)
                    <div class="col-12 col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="layers[]" value="{{ $layer->id }}"
                                   id="pl-{{ $layer->id }}"
                                   @checked(in_array($layer->id, $selLayers))>
                            <label class="form-check-label" for="pl-{{ $layer->id }}" style="font-size:13px;">
                                {{ $layer->name }}
                                <span class="text-muted" style="font-size:11px;">({{ $layer->code }})</span>
                            </label>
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
                <h6 class="sig-card-title"><i class="bi bi-toggles me-2 text-ceeac"></i>Visibilité</h6>
            </div>
            <div class="sig-card-body">
                <div class="d-flex justify-content-between align-items-center p-3 rounded border bg-light">
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">Projet public</div>
                        <div class="text-muted" style="font-size:11px;">Visible sans authentification</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_public"
                               value="1" @checked(old('is_public', $project?->is_public))>
                    </div>
                </div>
            </div>
        </div>

        <div class="sig-card">
            <div class="sig-card-body d-flex flex-column gap-2">
                <button type="submit" class="btn-ceeac w-100">
                    <i class="bi bi-save"></i>
                    {{ $project ? 'Enregistrer' : 'Créer le projet' }}
                </button>
                <a href="{{ $project ? route('projects.show', $project) : route('projects.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i> Annuler
                </a>
            </div>
        </div>

    </div>
</div>
