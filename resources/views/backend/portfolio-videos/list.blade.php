@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Portfolio Videos',
        'subtitle' => $details->total() . ' ' . Str::plural('video', $details->total()),
        'action' => ['label' => 'Add Video', 'url' => route('portfolio-video-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search company or link…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">Thumbnail</th>
                        <th>Company</th>
                        <th class="d-none d-md-table-cell">Video Link</th>
                        <th class="d-none d-lg-table-cell">Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td>
                                @if ($detail->thumbnail)
                                    <img src="{{ asset('storage/' . $detail->thumbnail) }}" alt="" class="admin-thumb">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-solid fa-film"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->company_name ?: '—' }}</div>
                                @if ($detail->description)
                                    <div class="small text-muted">{{ Str::limit(strip_tags($detail->description), 80) }}</div>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell small" style="max-width: 280px">
                                @if ($detail->video_link)
                                    <a href="{{ $detail->video_link }}" target="_blank" rel="noopener" class="d-inline-block text-truncate" style="max-width: 260px" title="{{ $detail->video_link }}">{{ $detail->video_link }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell small text-muted text-nowrap">{{ $detail->updated_at?->format('d M Y') }}</td>
                            <td class="table-actions">
                                @if ($detail->video_link)
                                    <a href="{{ $detail->video_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Watch video" aria-label="Watch video"><i class="fa-solid fa-play"></i></a>
                                @endif
                                <a href="{{ route('portfolio-video-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('portfolio-video-details.destroy', $detail->id), 'confirm' => 'Delete this portfolio video?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="admin-empty"><i class="fa-solid fa-film"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No portfolio videos yet. @endif</div>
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
