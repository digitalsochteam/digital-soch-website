@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Welcome back, ' . (auth()->user()->employeeName ?: 'Admin')])

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-sm-6 col-xl-4">
                <a href="{{ route($stat['route']) }}" class="admin-card stat-card">
                    <span class="stat-icon"><i class="fa-solid {{ $stat['icon'] }}"></i></span>
                    <span>
                        <span class="stat-value d-block">{{ number_format($stat['value']) }}</span>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                    </span>
                </a>
            </div>
        @endforeach
    </div>

    <div class="admin-card">
        <div class="admin-card-header d-flex justify-content-between align-items-center">
            <span>Latest quote leads</span>
            <a href="{{ route('quote-lead-details.index') }}" class="small fw-normal text-decoration-none">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <tbody>
                    @forelse ($recentLeads as $lead)
                        <tr>
                            <td class="fw-semibold">{{ $lead->fullname }}</td>
                            <td class="small"><a href="tel:{{ $lead->mobile }}">{{ $lead->mobile }}</a></td>
                            <td class="small text-muted d-none d-md-table-cell">{{ Str::limit($lead->message, 70) ?: '—' }}</td>
                            <td class="small text-muted text-end text-nowrap">{{ $lead->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td><div class="admin-empty"><i class="fa-regular fa-envelope-open"></i>No leads yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
