@php
    $heads = [];

    if (isset($detail) && $detail->head) {
        if (is_array($detail->head)) {
            // already array
            $heads = $detail->head;
        } elseif (is_string($detail->head)) {
            // decode JSON string
            $decoded = json_decode($detail->head, true);
            $heads = is_array($decoded) ? $decoded : [];
        }
    }
@endphp

<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Details</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="product_package_id" class="form-label">Package <span class="text-danger">*</span></label>
                <select name="product_package_id" id="product_package_id" class="form-select @error('product_package_id') is-invalid @enderror" required>
                    <option value="">-- Choose --</option>
                    @foreach ($packages as $id => $title)
                        <option value="{{ $id }}"
                            {{ old('product_package_id', $detail->product_package_id ?? '') == $id ? 'selected' : '' }}>
                            {{ $title }}
                        </option>
                    @endforeach
                </select>
                @error('product_package_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                    value="{{ old('title', $detail->title ?? '') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                    rows="4">{{ old('description', $detail->description ?? '') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-md-3">
                <label for="color" class="form-label">Color</label>
                <input type="color" name="color" id="color" class="form-control form-control-color @error('color') is-invalid @enderror"
                    value="{{ old('color', $detail->color ?? '') }}">
                @error('color')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="ispopular" class="form-label">Is Popular?</label>
                <select name="ispopular" id="ispopular" class="form-select @error('ispopular') is-invalid @enderror">
                    <option value="0" {{ old('ispopular', $detail->ispopular ?? 0) == 0 ? 'selected' : '' }}>False</option>
                    <option value="1" {{ old('ispopular', $detail->ispopular ?? 0) == 1 ? 'selected' : '' }}>True</option>
                </select>
                @error('ispopular')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'image',
                    'label' => 'Image',
                    'current' => $detail->image ?? null,
                    'help' => 'JPG, PNG or WebP, up to 2 MB' . (isset($detail) ? ' — leave empty to keep the current one' : ''),
                ])
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">Features</div>

        <div id="key-value-wrapper">
            @forelse ($heads as $i => $head)
                <div class="row g-2 key-value-item mb-2">
                    <div class="col-md-5">
                        <input type="text" name="head[{{ $i }}][key]" class="form-control"
                            value="{{ $head['key'] ?? '' }}" placeholder="Enter Key (e.g. Adwords)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="head[{{ $i }}][value]" class="form-control"
                            value="{{ $head['value'] ?? '' }}" placeholder="Enter Value (e.g. 25000)">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="button" class="btn btn-outline-danger remove-item w-100"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                    </div>
                </div>
            @empty
                <div class="row g-2 key-value-item mb-2">
                    <div class="col-md-5">
                        <input type="text" name="head[0][key]" class="form-control"
                            placeholder="Enter Key (e.g. Adwords)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="head[0][value]" class="form-control"
                            placeholder="Enter Value (e.g. 25000)">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="button" class="btn btn-outline-danger remove-item w-100"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                    </div>
                </div>
            @endforelse
        </div>

        <button type="button" id="add-more" class="btn btn-outline-primary btn-sm mt-2"><i class="fa-solid fa-plus me-1"></i>Add Feature</button>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Plan' }}</button>
        <a href="{{ route('package-subscription-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>

@push('scripts')
    <script>
        // Start after the highest existing index so new rows never overwrite saved ones
        let featureIndex = {{ count($heads) ? max(array_map('intval', array_keys($heads))) + 1 : 1 }};

        document.getElementById('add-more').addEventListener('click', function() {
            const wrapper = document.getElementById('key-value-wrapper');

            const newItem = document.createElement('div');
            newItem.classList.add('row', 'g-2', 'key-value-item', 'mb-2');

            newItem.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="head[${featureIndex}][key]" class="form-control" placeholder="Enter Key" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="head[${featureIndex}][value]" class="form-control" placeholder="Enter Value" required>
                </div>
                <div class="col-md-2 d-flex">
                    <button type="button" class="btn btn-outline-danger remove-item w-100"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                </div>
            `;

            wrapper.appendChild(newItem);
            featureIndex++;
        });

        document.getElementById('key-value-wrapper').addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-item');
            if (btn) {
                btn.closest('.key-value-item').remove();
            }
        });
    </script>
@endpush
