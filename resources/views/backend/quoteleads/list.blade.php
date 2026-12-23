@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Quote Leads',
        'subtitle' => $leads->total() . ' ' . Str::plural('lead', $leads->total()) . ' from the website quote form',
    ])

    <div class="admin-card">
        @include('backend.partials.search', ['placeholder' => 'Search name, phone, email, city…', 'results' => $leads])
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Received</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th class="d-none d-md-table-cell">City</th>
                        <th class="d-none d-lg-table-cell">Message</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr>
                            <td class="text-nowrap small">
                                {{ $lead->created_at?->format('d M Y') }}
                                <div class="text-muted">{{ $lead->created_at?->format('h:i A') }}</div>
                            </td>
                            <td class="fw-semibold">{{ $lead->fullname }}</td>
                            <td class="small">
                                <a href="tel:{{ $lead->mobile }}" class="text-nowrap">{{ $lead->mobile }}</a>
                                @if ($lead->email)
                                    <div><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></div>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell">{{ $lead->city ?: '—' }}</td>
                            <td class="d-none d-lg-table-cell small" style="max-width: 320px">
                                @if ($lead->subject)
                                    <div class="fw-semibold">{{ $lead->subject }}</div>
                                @endif
                                <span class="text-muted">{{ Str::limit($lead->message, 140) ?: '—' }}</span>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $lead->status }}</span></td>
                            <td class="table-actions">
                                @include('backend.partials.delete-button', ['url' => route('quote-lead-details.destroy', $lead->id), 'confirm' => 'Delete this lead?'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="admin-empty"><i class="fa-regular fa-envelope-open"></i>@if (request('q')) No results for “{{ request('q') }}”. @else No quote leads yet. @endif</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($leads->hasPages())
            <div class="admin-card-footer">{{ $leads->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
