{{-- Shared form fields for Boat create & edit --}}

<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Nom du bateau <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $boat->name ?? '') }}"
           placeholder="Ex : Mistral" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="registration_number" class="form-label fw-semibold">
        Numéro d'immatriculation <span class="text-danger">*</span>
    </label>
    <input type="text" id="registration_number" name="registration_number"
           class="form-control @error('registration_number') is-invalid @enderror"
           value="{{ old('registration_number', $boat->registration_number ?? '') }}"
           placeholder="Ex : MA-001-AB" required>
    @error('registration_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="type" class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
        <option value="">Sélectionner</option>
        @foreach(['Voilier', 'Zodiac', 'Vedette', 'Semi-rigide', 'Catamaran', 'Kayak', 'Autre'] as $type)
            <option value="{{ $type }}"
                {{ old('type', $boat->type ?? '') === $type ? 'selected' : '' }}>
                {{ $type }}
            </option>
        @endforeach
    </select>
    @error('type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="year" class="form-label fw-semibold">Année de construction</label>
    <input type="number" id="year" name="year"
           class="form-control @error('year') is-invalid @enderror"
           value="{{ old('year', $boat->year ?? '') }}"
           min="1900" max="{{ date('Y') }}" placeholder="Ex : 2018">
    @error('year')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="notes" class="form-label fw-semibold">Notes</label>
    <textarea id="notes" name="notes" rows="3"
              class="form-control @error('notes') is-invalid @enderror"
              placeholder="Ex : coque réparée en 2022, moteur neuf...">{{ old('notes', $boat->notes ?? '') }}</textarea>
    @error('notes')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
