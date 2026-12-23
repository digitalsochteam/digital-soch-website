<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Details</div>

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', $detail->title ?? '') }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-7">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                    rows="5">{{ old('description', $detail->description ?? '') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-5">
                @include('backend.partials.image-input', [
                    'name' => 'image',
                    'label' => 'Image',
                    'current' => $detail->image ?? null,
                    'help' => 'JPG, PNG, GIF or SVG, up to 2 MB' . (isset($detail) ? ' — leave empty to keep the current one' : ''),
                ])
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">SEO</div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">/package/</span>
                <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug"
                    value="{{ old('slug', $detail->slug ?? '') }}" required>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="meta_title" class="form-label">SEO Title</label>
            <input type="text" name="meta_title" id="meta_title" class="form-control"
                value="{{ old('meta_title', $detail->meta_title ?? '') }}">
        </div>
        <div>
            <label for="meta_description" class="form-label">SEO Meta Tags</label>
            <textarea name="meta_description" id="meta_description" class="form-control font-monospace small" rows="6">{{ old('meta_description', $detail->meta_description ?? '') }}</textarea>
            <div class="form-text">HTML tags added to the page's &lt;head&gt;, e.g. &lt;meta name="description" content="..."&gt;</div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Package' }}</button>
        <a href="{{ route('package-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
