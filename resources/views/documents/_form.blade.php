<div class="row g-4">
    <div class="col-lg-8">

        {{-- Identification --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-info-circle me-2 text-ceeac"></i>Identification</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $document?->title) }}"
                               placeholder="Titre complet du document">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Référence officielle</label>
                        <input type="text" name="reference" class="form-control"
                               value="{{ old('reference', $document?->reference) }}"
                               placeholder="CEEAC/DOC/2026/001" style="font-family:monospace;">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Auteur(s)</label>
                        <input type="text" name="author" class="form-control"
                               value="{{ old('author', $document?->author) }}"
                               placeholder="Nom de l'auteur ou de l'équipe">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date du document</label>
                        <input type="date" name="document_date" class="form-control"
                               value="{{ old('document_date', $document?->document_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description / Résumé</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Résumé du contenu, objectif du document…">{{ old('description', $document?->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Classification --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Classification</h6>
            </div>
            <div class="sig-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type de document <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($types as $val => $label)
                                <option value="{{ $val }}" @selected(old('type', $document?->type) === $val)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type d'accès <span class="text-danger">*</span></label>
                        <select name="access_type" class="form-select @error('access_type') is-invalid @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($accessTypes as $val => $info)
                                <option value="{{ $val }}" @selected(old('access_type', $document?->access_type) === $val)>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('access_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Domaine thématique</label>
                        <select name="domain_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($domains as $domain)
                                <option value="{{ $domain->id }}"
                                    @selected(old('domain_id', $document?->domain_id) == $domain->id)>
                                    {{ $domain->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Langue</label>
                        <select name="language" class="form-select">
                            <option value="fr" @selected(old('language', $document?->language ?? 'fr') === 'fr')>Français</option>
                            <option value="en" @selected(old('language', $document?->language) === 'en')>English</option>
                            <option value="pt" @selected(old('language', $document?->language) === 'pt')>Português</option>
                            <option value="ar" @selected(old('language', $document?->language) === 'ar')>العربية</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organisation</label>
                        <select name="organisation_id" class="form-select">
                            <option value="">— Aucune —</option>
                            @foreach($organisations as $org)
                                <option value="{{ $org->id }}"
                                    @selected(old('organisation_id', $document?->organisation_id) == $org->id)>
                                    {{ $org->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Projet associé</label>
                        <select name="project_id" class="form-select">
                            <option value="">— Aucun —</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    @selected(old('project_id', $document?->project_id) == $project->id)>
                                    {{ $project->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fichier --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-paperclip me-2 text-ceeac"></i>Fichier</h6>
            </div>
            <div class="sig-card-body">
                @if($document?->file_name)
                <div class="alert alert-info d-flex align-items-center gap-2 mb-3" style="font-size:13px;">
                    <i class="bi bi-file-earmark-check-fill fs-5"></i>
                    <div>
                        <strong>Fichier actuel :</strong> {{ $document->file_name }}
                        <span class="text-muted">({{ $document->file_size_label }})</span>
                    </div>
                </div>
                @endif
                <div>
                    <label class="form-label fw-semibold">
                        {{ $document ? 'Remplacer le fichier' : 'Fichier à téléverser' }}
                    </label>
                    <input type="file" name="file"
                           class="form-control @error('file') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.7z,.png,.jpg">
                    <div class="form-text">PDF, Word, Excel, PowerPoint, ZIP, images. Max 50 Mo.</div>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Pays membres --}}
        <div class="sig-card mb-4">
            <div class="sig-card-header">
                <h6 class="sig-card-title"><i class="bi bi-flag me-2 text-ceeac"></i>Pays membres concernés</h6>
            </div>
            <div class="sig-card-body">
                @php $selCountries = old('countries', $document?->countries?->pluck('id')->toArray() ?? []); @endphp
                <div class="row g-2">
                    @foreach($countries as $country)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="countries[]" value="{{ $country->id }}"
                                   id="dc-{{ $country->id }}"
                                   @checked(in_array($country->id, $selCountries))>
                            <label class="form-check-label" for="dc-{{ $country->id }}" style="font-size:13px;">
                                {{ $country->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        @if($document)
        <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
            <div class="sig-card-body">
                <div class="fw-semibold mb-1" style="font-size:13px;">Statut actuel</div>
                <span class="badge bg-{{ $document->statusColor() }} fs-6">
                    <i class="bi {{ $document->statusIcon() }} me-1"></i>{{ $document->statusLabel() }}
                </span>
            </div>
        </div>
        @else
        <div class="sig-card mb-4" style="border-left:4px solid var(--ceeac-blue);">
            <div class="sig-card-body" style="font-size:12px;color:#6b7280;">
                <div class="fw-semibold mb-1" style="font-size:13px;">
                    <i class="bi bi-info-circle-fill text-ceeac me-1"></i> Workflow
                </div>
                Créé au statut <strong>Brouillon</strong>. Soumettez-le pour validation avant publication.
            </div>
        </div>
        @endif

        <div class="sig-card">
            <div class="sig-card-body d-flex flex-column gap-2">
                <button type="submit" class="btn-ceeac w-100">
                    <i class="bi bi-save"></i>
                    {{ $document ? 'Enregistrer' : 'Ajouter le document' }}
                </button>
                <a href="{{ $document ? route('documents.show', $document) : route('documents.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i> Annuler
                </a>
            </div>
        </div>

    </div>
</div>
