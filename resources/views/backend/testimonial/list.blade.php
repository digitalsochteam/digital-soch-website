@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Testimonials',
        'subtitle' => $details->total() . ' ' . Str::plural('testimonial', $details->total()),
        'action' => ['label' => 'Add Testimonial', 'url' => route('testimonial-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search name or review…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">Image</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Rating</th>
                        <th class="d-none d-lg-table-cell">Review</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td>
                                @if ($detail->image)
                                    <img src="{{ asset('storage/' . $detail->image) }}" alt="" class="admin-thumb">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-user"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->name }}</div>
                                <div class="small text-muted">{{ $detail->designation }}</div>
                            </td>
                            <td class="d-none d-md-table-cell text-nowrap" title="{{ $detail->star }} / 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $detail->star ? 'solid' : 'regular' }} fa-star" style="color: #f5a623"></i>
                                @endfor
                            </td>
                            <td class="d-none d-lg-table-cell text-muted small" style="max-width: 360px">
                                {{ Str::limit($detail->review, 110) }}
                            </td>
                            <td class="table-actions">
                                <a href="{{ route('testimonial-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('testimonial-details.destroy', $detail->id), 'confirm' => 'Delete this testimonial?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="admin-empty"><i class="fa-regular fa-comments"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No testimonials yet. @endif</div>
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
