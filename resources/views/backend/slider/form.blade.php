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

        <div>
            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                rows="5" required>{{ old('description', $detail->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">Links To</div>

        <div class="row g-3">
            <div class="col-md-4">
                <label for="tablename" class="form-label">Type <span class="text-danger">*</span></label>
                <select class="form-select @error('tablename') is-invalid @enderror" id="tablename" name="tablename" required>
                    <option value="">-- Select Type --</option>
                    <option value="product" {{ old('tablename', $detail->tablename ?? '') == 'product' ? 'selected' : '' }}>Product</option>
                    <option value="package" {{ old('tablename', $detail->tablename ?? '') == 'package' ? 'selected' : '' }}>Package</option>
                </select>
                @error('tablename')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="itemid" class="form-label">Select Item <span class="text-danger">*</span></label>
                <select name="itemid" id="itemid" class="form-select @error('itemid') is-invalid @enderror" required>
                    <option value="">-- Choose --</option>
                    {{-- Filled by JS based on the selected type --}}
                </select>
                @error('itemid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="slug" class="form-label">Slug For SEO <span class="text-danger">*</span></label>
                <input type="text" name="slug" id="slug" readonly class="form-control @error('slug') is-invalid @enderror"
                    value="{{ old('slug', $detail->slug ?? '') }}" required>
                <div class="form-text">Filled automatically from the selected item.</div>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">Images</div>

        <div class="row g-3">
            <div class="col-md-4">
                @include('backend.partials.image-input', ['name' => 'image_one', 'label' => 'Slider Image One', 'current' => $detail->image_one ?? null, 'required' => !isset($edit), 'help' => isset($edit) ? 'Optional. Leave empty to keep the current image.' : null])
            </div>
            <div class="col-md-4">
                @include('backend.partials.image-input', ['name' => 'image_two', 'label' => 'Slider Image Two', 'current' => $detail->image_two ?? null, 'required' => !isset($edit), 'help' => isset($edit) ? 'Optional. Leave empty to keep the current image.' : null])
            </div>
            <div class="col-md-4">
                @include('backend.partials.image-input', ['name' => 'image_symbol', 'label' => 'Image Symbol', 'current' => $detail->image_symbol ?? null, 'required' => !isset($edit), 'help' => isset($edit) ? 'Optional. Leave empty to keep the current image.' : null])
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Slider' }}</button>
        <a href="{{ route('slider-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>

@push('scripts')
    <script>
        (function() {
            // ---------- Populate Items & Slug ----------
            const products = @json($productList);
            const packages = @json($packageList);

            const typeSelect = document.getElementById('tablename');
            const itemSelect = document.getElementById('itemid');
            const slugInput = document.getElementById('slug');

            function itemsFor(type) {
                if (type === 'product') return products;
                if (type === 'package') return packages;
                return {};
            }

            function populateItems(type) {
                itemSelect.innerHTML = '<option value="">-- Choose --</option>';

                for (const [id, data] of Object.entries(itemsFor(type))) {
                    const option = document.createElement('option');
                    option.value = id;
                    option.textContent = data.name;
                    itemSelect.appendChild(option);
                }

                // Reset slug when type changes
                slugInput.value = '';
            }

            itemSelect.addEventListener('change', function() {
                const item = itemsFor(typeSelect.value)[this.value];
                slugInput.value = item ? item.slug : '';
            });

            typeSelect.addEventListener('change', function() {
                populateItems(this.value);
            });

            // Pre-select values when editing / after a validation error
            const oldType = @json(old('tablename', $detail->tablename ?? ''));
            const oldItem = @json((string) old('itemid', $detail->itemid ?? ''));

            if (oldType) {
                populateItems(oldType);
                if (oldItem) {
                    itemSelect.value = oldItem;
                    const item = itemsFor(oldType)[oldItem];
                    if (item) slugInput.value = item.slug;
                }
            }
        })();
    </script>
@endpush
