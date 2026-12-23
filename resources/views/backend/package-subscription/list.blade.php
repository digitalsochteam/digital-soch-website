@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Package Plans',
        'subtitle' => $details->total() . ' ' . Str::plural('plan', $details->total()),
        'action' => ['label' => 'Add Plan', 'url' => route('package-subscription-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search plan or package…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px" class="d-none d-sm-table-cell">Image</th>
                        <th>Plan</th>
                        <th class="d-none d-md-table-cell">Package</th>
                        <th class="d-none d-md-table-cell">Popular</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td class="d-none d-sm-table-cell">
                                @if ($detail->image)
                                    <img src="{{ asset('storage/' . $detail->image) }}" alt="" class="admin-thumb">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold d-flex align-items-center gap-2">
                                    @if ($detail->color)
                                        <span class="d-inline-block rounded-circle border" style="width:12px;height:12px;background:{{ $detail->color }}"></span>
                                    @endif
                                    {{ $detail->title }}
                                </div>
                                <div class="small text-muted d-md-none">{{ $detail->productPackage->title ?? '—' }}</div>
                            </td>
                            <td class="d-none d-md-table-cell small">{{ $detail->productPackage->title ?? '—' }}</td>
                            <td class="d-none d-md-table-cell">
                                @if ($detail->ispopular)
                                    <span class="badge text-bg-warning"><i class="fa-solid fa-star me-1"></i>Popular</span>
                                @else
                                    <span class="text-muted small">No</span>
                                @endif
                            </td>
                            <td class="table-actions">
                                @if ($detail->productPackage?->slug)
                                    <a href="{{ route('package.show', $detail->productPackage->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website" aria-label="View on website"><i class="fa-solid fa-eye"></i></a>
                                @endif
                                <a href="{{ route('package-subscription-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('package-subscription-details.destroy', $detail->id), 'confirm' => 'Delete this plan?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="admin-empty"><i class="fa-solid fa-tags"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No plans yet. @endif</div>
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
