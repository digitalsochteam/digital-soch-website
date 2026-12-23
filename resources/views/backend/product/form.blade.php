@php
    $categoryTree = array_values(getCategoryList()); // helper data

    // $detail will be null on create
    $faqs = isset($detail) && $detail->faqs
        ? (is_array($detail->faqs) ? $detail->faqs : json_decode($detail->faqs, true))
        : [];
    $faqs = is_array($faqs) ? $faqs : [];
@endphp

<div class="admin-card form-card">
    <div class="form-section">
        <div class="form-section-title">Details</div>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="product_id" class="form-label">Package <span class="text-danger">*</span></label>
                <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                    <option value="">-- Choose --</option>
                    @foreach ($packages as $id => $title)
                        <option value="{{ $id }}"
                            {{ old('product_id', $detail->product_id ?? '') == $id ? 'selected' : '' }}>
                            {{ $title }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="position" class="form-label">Position</label>
                <input type="number" name="position" id="position" class="form-control @error('position') is-invalid @enderror" step="0.01"
                    value="{{ old('position', $detail->position ?? 0) }}">
                @error('position')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- CATEGORY --}}
            <div class="col-md-6">
                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="">-- Choose Category --</option>
                    <option value="__new__">+ Add New Category</option>
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- Add new category input --}}
                <div id="newCategoryWrapper" class="mt-2 d-none">
                    <input type="text" id="new_category" name="new_category" class="form-control"
                        placeholder="Enter new category">
                    <small id="category-warning" class="text-danger d-none">
                        This category already exists.
                    </small>
                </div>
            </div>

            {{-- SUB-CATEGORY --}}
            <div class="col-md-6">
                <label for="subcategory" class="form-label">Subcategory <span class="text-danger">*</span></label>
                <select id="subcategory" name="subcategory" class="form-select @error('subcategory') is-invalid @enderror" required>
                    <option value="">-- Choose Subcategory --</option>
                    <option value="__new__">+ Add New Subcategory</option>
                </select>
                @error('subcategory')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- Add new subcategory input --}}
                <div id="newSubWrapper" class="mt-2 d-none">
                    <input type="text" id="new_subcategory" name="new_subcategory" class="form-control"
                        placeholder="Enter new subcategory">
                    <small id="subcategory-warning" class="text-danger d-none">
                        This subcategory already exists in the selected category.
                    </small>
                </div>
            </div>

            <div class="col-md-6">
                <label for="product" class="form-label">Product Name</label>
                <input type="text" name="product" id="product" class="form-control @error('product') is-invalid @enderror"
                    value="{{ old('product', $detail->product ?? '') }}">
                <div class="form-text">Filled from the selected package; you can edit it.</div>
                @error('product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                @include('backend.partials.image-input', [
                    'name' => 'product_image',
                    'label' => 'Thumbnail',
                    'current' => $detail->product_image ?? null,
                    'required' => !isset($detail),
                    'help' => 'Image up to 2 MB' . (isset($detail) ? ' — leave empty to keep the current one' : ''),
                ])
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">Content</div>

        <div class="mb-3">
            <label for="product_subheading" class="form-label">Product Subheading <span class="text-danger">*</span></label>
            <textarea name="product_subheading" id="product_subheading" class="form-control @error('product_subheading') is-invalid @enderror" rows="4"
                required>{{ old('product_subheading', $detail->product_subheading ?? '') }}</textarea>
            @error('product_subheading')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="product_detail" class="form-label">Product Detail <span class="text-danger">*</span></label>
            <textarea name="product_detail" id="product_detail" class="form-control @error('product_detail') is-invalid @enderror" rows="6" required>{{ old('product_detail', $detail->product_detail ?? '') }}</textarea>
            @error('product_detail')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="product_details" class="form-label">Description</label>
            <textarea id="product_details" name="product_details" class="form-control summernote" rows="4">{{ old('product_details', $detail->product_details ?? '') }}</textarea>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">FAQs</div>

        <div id="faq-container">
            @forelse ($faqs as $i => $faq)
                <div class="faq-item mb-3 border p-3 rounded">
                    <input type="text" name="faqs[{{ $i }}][question]" class="form-control mb-2"
                        value="{{ $faq['question'] ?? '' }}" placeholder="Question">
                    <textarea name="faqs[{{ $i }}][answer]" class="form-control mb-2" rows="3" placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm add-faq"><i class="fa-solid fa-plus me-1"></i>Add FAQ</button>
                        @if ($i > 0)
                            <button type="button" class="btn btn-outline-danger btn-sm remove-faq"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                        @endif
                    </div>
                </div>
            @empty
                {{-- If no FAQ exists, render a single empty row --}}
                <div class="faq-item mb-3 border p-3 rounded">
                    <input type="text" name="faqs[0][question]" class="form-control mb-2" placeholder="Question">
                    <textarea name="faqs[0][answer]" class="form-control mb-2" rows="3" placeholder="Answer"></textarea>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm add-faq"><i class="fa-solid fa-plus me-1"></i>Add FAQ</button>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">SEO</div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">/product/</span>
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
        <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Save Changes' : 'Create Product' }}</button>
        <a href="{{ route('product-details.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</div>

@push('scripts')
    <script>
        // Data from backend
        const categoryTree = @json($categoryTree);
        const currentCategory = @json(old('category', $detail->category ?? ''));
        const currentSubcategory = @json(old('subcategory', $detail->subcategory ?? ''));

        document.addEventListener("DOMContentLoaded", function() {
            const categorySelect = document.getElementById('category');
            const subcategorySelect = document.getElementById('subcategory');

            const newCatWrap = document.getElementById('newCategoryWrapper');
            const newCatInput = document.getElementById('new_category');
            const catWarning = document.getElementById('category-warning');

            const newSubWrap = document.getElementById('newSubWrapper');
            const newSubInput = document.getElementById('new_subcategory');
            const subWarning = document.getElementById('subcategory-warning');

            /* ---------- 1. Fill Category Dropdown ---------- */
            categoryTree.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.category;
                opt.textContent = cat.category;
                categorySelect.appendChild(opt);
            });

            /* ---------- 2. Prefill Category & Subcategory ---------- */
            if (currentCategory) {
                categorySelect.value = currentCategory;
                // populate subcategories for this category
                populateSubcategories(currentCategory, function() {
                    if (currentSubcategory) {
                        subcategorySelect.value = currentSubcategory;
                    }
                });
            }

            /* ---------- 3. When Category Changes ---------- */
            categorySelect.addEventListener('change', function() {
                const val = this.value;

                // reset subcategory list
                subcategorySelect.innerHTML =
                    `<option value="">-- Choose Subcategory --</option>
                 <option value="__new__">+ Add New Subcategory</option>`;

                newCatWrap.classList.add('d-none');
                newCatInput.value = '';
                newCatInput.required = false;
                catWarning.classList.add('d-none');

                if (val === '__new__') {
                    newCatWrap.classList.remove('d-none');
                    newCatInput.required = true;
                    return;
                }

                populateSubcategories(val);
            });

            /* ---------- 4. When Subcategory Changes ---------- */
            subcategorySelect.addEventListener('change', function() {
                const val = this.value;

                newSubWrap.classList.add('d-none');
                newSubInput.value = '';
                newSubInput.required = false;
                subWarning.classList.add('d-none');

                if (val === '__new__') {
                    newSubWrap.classList.remove('d-none');
                    newSubInput.required = true;
                }
            });

            /* ---------- 5. Duplicate Checks ---------- */
            newCatInput.addEventListener('input', function() {
                const val = this.value.trim().toLowerCase();
                const exists = categoryTree.some(c => c.category.toLowerCase() === val);
                catWarning.classList.toggle('d-none', !exists);
            });

            newSubInput.addEventListener('input', function() {
                const currentCat = categorySelect.value;
                const val = this.value.trim().toLowerCase();
                const selectedCat = categoryTree.find(c => c.category === currentCat);
                const exists = selectedCat?.subcategories.some(
                    sc => sc.subcategory.toLowerCase() === val
                );
                subWarning.classList.toggle('d-none', !exists);
            });

            /* ---------- 6. Helper: Populate Subcategories ---------- */
            function populateSubcategories(categoryName, callback) {
                subcategorySelect.innerHTML =
                    `<option value="">-- Choose Subcategory --</option>
                 <option value="__new__">+ Add New Subcategory</option>`;

                const selectedCat = categoryTree.find(c => c.category === categoryName);
                if (selectedCat) {
                    selectedCat.subcategories.forEach(sc => {
                        const opt = document.createElement('option');
                        opt.value = sc.subcategory;
                        opt.textContent = sc.subcategory;
                        subcategorySelect.appendChild(opt);
                    });
                }
                if (typeof callback === 'function') callback();
            }
        });

        document.getElementById('product_id').addEventListener('change', function() {
            let selectedText = this.options[this.selectedIndex].text.trim();
            document.getElementById('product').value = selectedText !== "-- Choose --" ? selectedText : "";
        });

        // Start after the highest existing FAQ index so new rows never overwrite saved ones
        let faqIndex = {{ count($faqs) ? max(array_map('intval', array_keys($faqs))) + 1 : 1 }};
        const faqContainer = document.getElementById('faq-container');

        // Event delegation: handle clicks on Add / Remove inside faq-container
        faqContainer.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.add-faq');
            const removeBtn = e.target.closest('.remove-faq');

            // Add new FAQ
            if (addBtn) {
                const item = document.createElement('div');
                item.classList.add('faq-item', 'mb-3', 'border', 'p-3', 'rounded');

                item.innerHTML = `
                <input type="text" name="faqs[${faqIndex}][question]" class="form-control mb-2" placeholder="Question">
                <textarea name="faqs[${faqIndex}][answer]" class="form-control mb-2" rows="3" placeholder="Answer"></textarea>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm add-faq"><i class="fa-solid fa-plus me-1"></i>Add FAQ</button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-faq"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                </div>
            `;

                faqContainer.appendChild(item);
                faqIndex++;
            }

            // Remove FAQ
            if (removeBtn) {
                removeBtn.closest('.faq-item').remove();
            }
        });
    </script>
@endpush
