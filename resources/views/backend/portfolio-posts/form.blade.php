<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Post Image</div>
        <div class="row">
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'image',
                    'label' => 'Post Image',
                    'current' => $detail->image ?? null,
                    'required' => !isset($edit),
                    'help' => isset($edit) ? 'Optional. Leave empty to keep the current image.' : 'JPG, PNG or WebP image',
                ])
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Post' }}</button>
        <a href="{{ route('portfolio-post-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
