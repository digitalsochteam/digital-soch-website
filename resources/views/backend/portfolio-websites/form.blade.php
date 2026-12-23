<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Details</div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="website_name" class="form-label">Website Name</label>
                <input type="text" name="website_name" id="website_name"
                    class="form-control @error('website_name') is-invalid @enderror" placeholder="Enter website name"
                    value="{{ old('website_name', $detail->website_name ?? '') }}">
                @error('website_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="website_link" class="form-label">Website Link</label>
                <input type="url" name="website_link" id="website_link"
                    class="form-control @error('website_link') is-invalid @enderror" placeholder="https://example.com"
                    value="{{ old('website_link', $detail->website_link ?? '') }}">
                @error('website_link')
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
        <div class="form-section-title">Media</div>

        <div class="row g-3">
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'iamge',
                    'label' => 'Website Image',
                    'current' => $detail->iamge ?? null,
                    'help' => isset($edit) ? 'Optional. Leave empty to keep the current image.' : 'JPG, PNG or WebP image',
                ])
            </div>
            <div class="col-md-6">
                <label for="file" class="form-label">Attach File</label>
                <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">{{ isset($edit) ? 'Optional. Leave empty to keep the current file.' : 'Any file, e.g. a screenshot or PDF.' }}</div>

                @if (!empty($detail->file))
                    @php
                        $filePath = asset('storage/' . $detail->file);
                        $extension = strtolower(pathinfo($detail->file, PATHINFO_EXTENSION));
                    @endphp
                    <div class="mt-2">
                        @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                            <div class="current-image">
                                <img src="{{ $filePath }}" alt="Current file">
                            </div>
                        @elseif ($extension === 'pdf')
                            <iframe src="{{ $filePath }}" class="w-100 border rounded" style="height: 320px" title="Current file"></iframe>
                        @else
                            <a href="{{ $filePath }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-file me-1"></i>View Uploaded File
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Website' }}</button>
        <a href="{{ route('portfolio-website-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>
