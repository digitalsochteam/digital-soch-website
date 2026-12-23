<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Content</div>

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', $detail->title ?? '') }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="8">{{ old('description', $detail->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="tags" class="form-label">Tags</label>
                <input type="text" class="form-control @error('tags') is-invalid @enderror" id="tags" name="tags"
                    value="{{ old('tags', isset($detail->tags) ? implode(',', $detail->tags) : '') }}">
                <div class="form-text">Separate with commas, e.g. seo,marketing,google</div>
            </div>
            <div class="col-md-6">
                @include('backend.partials.image-input', ['name' => 'image', 'label' => 'Image', 'current' => $detail->image ?? null, 'help' => 'JPG or PNG, up to 2 MB'])
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">SEO</div>
        <div class="mb-3">
            <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">/blog/</span>
                <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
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
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Blog' }}</button>
        <a href="{{ route('blog-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
