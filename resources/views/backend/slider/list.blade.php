@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Sliders',
        'subtitle' => $details->total() . ' ' . Str::plural('slide', $details->total()),
        'action' => ['label' => 'Add Slider', 'url' => route('slider-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search sliders…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">Image</th>
                        <th>Title</th>
                        <th class="d-none d-md-table-cell">Type</th>
                        <th class="d-none d-lg-table-cell">Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td>
                                @if ($detail->image_symbol)
                                    <img src="{{ asset('storage/' . $detail->image_symbol) }}" alt="" class="admin-thumb">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->title }}</div>
                                <div class="small text-muted">{{ $detail->slug }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($detail->tablename)
                                    <span class="badge text-bg-light border text-capitalize">{{ $detail->tablename }}</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell text-muted small" style="max-width: 360px">
                                {{ Str::limit(html_entity_decode(strip_tags($detail->description)), 110) }}
                            </td>
                            <td class="table-actions">
                                <a href="{{ route('slider-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('slider-details.destroy', $detail->id), 'confirm' => 'Delete this slider?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="admin-empty"><i class="fa-regular fa-images"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No sliders yet. @endif</div>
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
