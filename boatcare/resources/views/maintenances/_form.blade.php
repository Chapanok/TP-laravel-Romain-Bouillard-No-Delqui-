{{-- Shared form fields for Maintenance create & edit --}}

<div class="mb-3">
    <label for="boat_id" class="form-label fw-semibold">Bateau <span class="text-danger">*</span></label>
    <select id="boat_id" name="boat_id"
            class="form-select @error('boat_id') is-invalid @enderror" required>
        <option value="">— Sélectionner un bateau —</option>
        @foreach($boats as $boat)
            <option value="{{ $boat->id }}"
                {{ old('boat_id', $maintenance->boat_id ?? request('boat_id')) == $boat->id ? 'selected' : '' }}>
                {{ $boat->name }} ({{ $boat->type }})
            </option>
        @endforeach
    </select>
    @error('boat_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
    <input type="text" id="title" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $maintenance->title ?? '') }}"
           placeholder="Ex : Vidange moteur" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="performed_at" class="form-label fw-semibold">
            Date d'intervention <span class="text-danger">*</span>
        </label>
        <input type="date" id="performed_at" name="performed_at"
               class="form-control @error('performed_at') is-invalid @enderror"
               value="{{ old('performed_at', isset($maintenance) ? $maintenance->performed_at->format('Y-m-d') : '') }}"
               required>
        @error('performed_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="next_due_at" class="form-label fw-semibold">Prochaine révision</label>
        <input type="date" id="next_due_at" name="next_due_at"
               class="form-control @error('next_due_at') is-invalid @enderror"
               value="{{ old('next_due_at', isset($maintenance) && $maintenance->next_due_at ? $maintenance->next_due_at->format('Y-m-d') : '') }}">
        @error('next_due_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="status" class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
    <select id="status" name="status"
            class="form-select @error('status') is-invalid @enderror" required>
        <option value="done"    {{ old('status', $maintenance->status ?? 'done') === 'done'    ? 'selected' : '' }}>✅ Effectué</option>
        <option value="pending" {{ old('status', $maintenance->status ?? '') === 'pending' ? 'selected' : '' }}>⏳ En attente</option>
        <option value="urgent"  {{ old('status', $maintenance->status ?? '') === 'urgent'  ? 'selected' : '' }}>🔴 Urgent</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Catégories</label>
    <div class="d-flex flex-wrap gap-2">
        @foreach($categories as $cat)
            <div class="form-check">
                <input class="form-check-input" type="checkbox"
                       id="cat_{{ $cat->id }}" name="categories[]" value="{{ $cat->id }}"
                       {{ in_array($cat->id, old('categories', isset($maintenance) ? $maintenance->categories->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                <label class="form-check-label" for="cat_{{ $cat->id }}">
                    <span class="badge" style="background-color: {{ $cat->color }}">{{ $cat->name }}</span>
                </label>
            </div>
        @endforeach
    </div>
    @error('categories')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">Description</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Détails de l'intervention...">{{ old('description', $maintenance->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
