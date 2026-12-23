@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Page SEO',
        'subtitle' => 'SEO title and meta tags for fixed website pages. Both fields are optional.',
    ])

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>SEO Title</th>
                        <th class="d-none d-md-table-cell">Meta Tags</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $page->label() }}</div>
                                <div class="small text-muted">{{ $page->path() }}</div>
                            </td>
                            <td class="small" style="max-width: 380px">{{ $page->meta_title ?: '— default site title —' }}</td>
                            <td class="d-none d-md-table-cell small text-muted text-nowrap">
                                {{ $page->meta_tags ? substr_count($page->meta_tags, '<') . ' tags' : 'None' }}
                            </td>
                            <td class="table-actions">
                                <a href="{{ url($page->path()) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website" aria-label="View on website"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('page-seo.edit', $page->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
