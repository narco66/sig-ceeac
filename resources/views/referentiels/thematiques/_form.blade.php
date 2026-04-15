<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $thematique->code ?? '') }}"
               placeholder="Ex: HYDRO" maxlength="20" required>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nom (français) <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $thematique->name ?? '') }}"
               placeholder="Ex: Ressources en eau" maxlength="150" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12">
        <label class="form-label fw-semibold">Nom (anglais)</label>
        <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
               value="{{ old('name_en', $thematique->name_en ?? '') }}"
               placeholder="Ex: Water Resources" maxlength="150">
        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                  rows="3" placeholder="Description du domaine thématique...">{{ old('description', $thematique->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Domaine parent</label>
        <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
            <option value="">— Domaine racine —</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}" {{ old('parent_id', $thematique->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>
            @endforeach
        </select>
        @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Couleur</label>
        <div class="input-group">
            <input type="color" name="color_hex"
                   class="form-control form-control-color @error('color_hex') is-invalid @enderror"
                   value="{{ old('color_hex', $thematique->color_hex ?? '#1A3A5C') }}"
                   title="Choisir une couleur">
            <input type="text" class="form-control" placeholder="#1A3A5C"
                   oninput="document.querySelector('[name=color_hex]').value=this.value"
                   value="{{ old('color_hex', $thematique->color_hex ?? '#1A3A5C') }}" maxlength="7">
        </div>
        @error('color_hex')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Icône Bootstrap</label>
        <div class="input-group">
            <span class="input-group-text" id="icon-preview">
                <i class="bi {{ old('icon', $thematique->icon ?? 'bi-tag') }}"></i>
            </span>
            <input type="text" name="icon"
                   class="form-control @error('icon') is-invalid @enderror"
                   value="{{ old('icon', $thematique->icon ?? '') }}"
                   placeholder="bi-tag" maxlength="60"
                   oninput="document.getElementById('icon-preview').innerHTML='<i class=bi '+this.value+'></i>'">
        </div>
        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Ordre d'affichage</label>
        <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
               value="{{ old('sort_order', $thematique->sort_order ?? 0) }}" min="0">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $thematique->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Actif</label>
        </div>
    </div>
</div>
