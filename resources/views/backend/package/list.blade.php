@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Packages',
        'subtitle' => $details->total() . ' ' . Str::plural('package', $details->total()),
        'action' => ['label' => 'Add Package', 'url' => route('package-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search packages…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">Image</th>
                        <th>Title</th>
                        <th class="d-none d-md-table-cell">Description</th>
                        <th class="d-none d-lg-table-cell">Updated</th>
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
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->title }}</div>
                                <div class="small text-muted">/package/{{ $detail->slug }}</div>
                            </td>
                            <td class="d-none d-md-table-cell text-muted small" style="max-width: 360px">
                                {{ Str::limit(html_entity_decode(strip_tags($detail->description ?? '')), 110) }}
                            </td>
                            <td class="d-none d-lg-table-cell small text-muted text-nowrap">{{ $detail->updated_at?->format('d M Y') }}</td>
                            <td class="table-actions">
                                <a href="{{ route('package.show', $detail->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website" aria-label="View on website"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('package-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('package-details.destroy', $detail->id), 'confirm' => 'Delete this package? Its plans will be deleted too.'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="admin-empty"><i class="fa-solid fa-boxes-stacked"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No packages yet. @endif</div>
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
