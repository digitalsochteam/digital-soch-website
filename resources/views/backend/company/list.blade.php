@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Portfolio Logos',
        'subtitle' => $details->total() . ' ' . Str::plural('logo', $details->total()),
        'action' => ['label' => 'Add Logo', 'url' => route('company-logo-details.create')],
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search logos…', 'results' => $details])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">Logo</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $detail)
                        <tr>
                            <td>
                                @if ($detail->image)
                                    <img src="{{ asset('storage/' . $detail->image) }}" alt="" class="admin-thumb" style="object-fit: contain">
                                @else
                                    <span class="admin-thumb d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $detail->name ?: '—' }}</div>
                            </td>
                            <td class="d-none d-md-table-cell text-muted small" style="max-width: 360px">
                                {{ Str::limit($detail->description, 110) }}
                            </td>
                            <td class="table-actions">
                                <a href="{{ route('company-logo-details.edit', $detail->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                                @include('backend.partials.delete-button', ['url' => route('company-logo-details.destroy', $detail->id), 'confirm' => 'Delete this logo?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="admin-empty"><i class="fa-regular fa-building"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No logos yet. @endif</div>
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
