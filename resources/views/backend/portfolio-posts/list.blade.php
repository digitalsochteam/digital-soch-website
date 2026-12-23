@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Portfolio Posts',
        'subtitle' => $details->total() . ' ' . Str::plural('post', $details->total()),
        'action' => ['label' => 'Add Post', 'url' => route('portfolio-post-details.create')],
    ])

    <div class="admin-card">
        @if ($details->isEmpty())
            <div class="admin-empty"><i class="fa-regular fa-images"></i>No portfolio posts yet.</div>
        @else
            <div class="p-3">
                <div class="row g-3">
                    @foreach ($details as $detail)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="card h-100 overflow-hidden">
                                <a href="{{ asset('storage/' . $detail->image) }}" target="_blank" rel="noopener" class="ratio ratio-1x1 bg-light d-block">
                                    <img src="{{ asset('storage/' . $detail->image) }}" alt="Portfolio post" class="w-100 h-100" style="object-fit: cover" loading="lazy">
                                </a>
                                <div class="card-body p-2 d-flex align-items-center justify-content-between gap-2">
                                    <span class="small text-muted text-nowrap">{{ $detail->updated_at?->format('d M Y') }}</span>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('portfolio-post-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                        @include('backend.partials.delete-button', ['url' => route('portfolio-post-details.destroy', $detail->id), 'confirm' => 'Delete this portfolio post?'])
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        @if ($details->hasPages())
            <div class="admin-card-footer">{{ $details->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
