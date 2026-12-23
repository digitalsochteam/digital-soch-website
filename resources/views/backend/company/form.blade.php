<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Logo</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name', $detail->name ?? '') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control @error('description') is-invalid @enderror" id="description"
                    name="description" value="{{ old('description', $detail->description ?? '') }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'image',
                    'label' => 'Image',
                    'current' => $detail->image ?? null,
                    'required' => !isset($edit),
                    'help' => isset($edit) ? 'Optional. Leave empty to keep the current logo.' : 'PNG with a transparent background works best.',
                ])
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Logo' }}</button>
        <a href="{{ route('company-logo-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
