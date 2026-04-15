<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label fw-semibold">SRID <span class="text-danger">*</span></label>
        <input type="number" name="srid" class="form-control @error('srid') is-invalid @enderror"
               value="{{ old('srid', $projection->srid ?? '') }}" placeholder="Ex: 4326" min="1" required>
        @error('srid')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Code numérique EPSG</div>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $projection->code ?? '') }}" placeholder="Ex: EPSG:4326" maxlength="30" required>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $projection->name ?? '') }}"
               placeholder="Ex: WGS 84" maxlength="200" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Type</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror">
            <option value="">— Sélectionner —</option>
            @foreach(['geographic', 'projected', 'geocentric', 'vertical', 'compound'] as $t)
            <option value="{{ $t }}" {{ old('type', $projection->type ?? '') == $t ? 'selected' : '' }}>
                {{ ucfirst($t) }}
            </option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Datum</label>
        <input type="text" name="datum" class="form-control @error('datum') is-invalid @enderror"
               value="{{ old('datum', $projection->datum ?? '') }}" placeholder="Ex: World Geodetic System 1984" maxlength="100">
        @error('datum')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Unité</label>
        <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror"
               value="{{ old('unit', $projection->unit ?? '') }}" placeholder="Ex: degree, metre" maxlength="40">
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12">
        <label class="form-label fw-semibold">Zone d'utilisation</label>
        <input type="text" name="area_of_use" class="form-control @error('area_of_use') is-invalid @enderror"
               value="{{ old('area_of_use', $projection->area_of_use ?? '') }}"
               placeholder="Ex: Afrique centrale — CEEAC" maxlength="200">
        @error('area_of_use')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="2"
                  placeholder="Description technique du système de coordonnées…">{{ old('description', $projection->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6 d-flex gap-4 align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_default" value="0">
            <input type="checkbox" class="form-check-input" name="is_default" id="is_default" value="1"
                   {{ old('is_default', $projection->is_default ?? false) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_default">SRC par défaut</label>
        </div>
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $projection->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Actif</label>
        </div>
    </div>
</div>
