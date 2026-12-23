<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Details</div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="company_name" class="form-label">Company Name</label>
                <input type="text" name="company_name" id="company_name"
                    class="form-control @error('company_name') is-invalid @enderror" placeholder="Enter company name"
                    value="{{ old('company_name', $detail->company_name ?? '') }}">
                @error('company_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="video_link" class="form-label">Video Link</label>
                <input type="url" name="video_link" id="video_link"
                    class="form-control @error('video_link') is-invalid @enderror" placeholder="https://youtube.com/..."
                    value="{{ old('video_link', $detail->video_link ?? '') }}">
                @error('video_link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4"
                class="form-control @error('description') is-invalid @enderror" placeholder="Write a short description...">{{ old('description', $detail->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">Thumbnail</div>
        <div class="row">
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'thumbnail',
                    'label' => 'Thumbnail Image',
                    'current' => $detail->thumbnail ?? null,
                    'help' => isset($edit) ? 'Optional. Leave empty to keep the current thumbnail.' : 'JPG, PNG or WebP image',
                ])
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Video' }}</button>
        <a href="{{ route('portfolio-video-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
