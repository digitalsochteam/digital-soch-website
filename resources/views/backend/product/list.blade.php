@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Products',
        'subtitle' => $details->total() . ' ' . Str::plural('product', $details->total()),
        'action' => ['label' => 'Add Product', 'url' => route('product-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search product, category or package…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:70px">#</th>
                        <th style="width:80px" class="d-none d-sm-table-cell">Image</th>
                        <th>Product</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th class="d-none d-lg-table-cell">Package</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td class="text-muted small">{{ $detail->position }}</td>
                            <td class="d-none d-sm-table-cell">
                                @if ($detail->product_image)
                                    <img src="{{ asset('storage/' . $detail->product_image) }}" alt="" class="admin-thumb">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->product ?: ($detail->subcategory ?: '—') }}</div>
                                @if ($detail->slug)
                                    <div class="small text-muted">/product/{{ $detail->slug }}</div>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell small">
                                {{ $detail->category }}
                                @if ($detail->subcategory)
                                    <span class="text-muted">&rsaquo;</span> {{ $detail->subcategory }}
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell small text-muted">{{ $detail->products->name ?? '—' }}</td>
                            <td class="table-actions">
                                @if ($detail->slug)
                                    <a href="{{ route('product.show', $detail->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website" aria-label="View on website"><i class="fa-solid fa-eye"></i></a>
                                @endif
                                <a href="{{ route('product-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('product-details.destroy', $detail->id), 'confirm' => 'Delete this product?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="admin-empty"><i class="fa-solid fa-box-open"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No products yet. @endif</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($details->hasPages())
            <div class="admin-card-footer">{{ $details->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
