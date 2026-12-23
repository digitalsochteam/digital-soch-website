{{--
    Search bar for admin lists. Sends ?q= to the current page (GET); the controller filters with adminSearch().
    @include('backend.partials.search', ['placeholder' => 'Search…', 'results' => $details])
--}}
<form method="GET" action="{{ url()->current() }}" class="admin-card-toolbar" role="search">
    <div class="input-group">
        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control border-start-0"
            placeholder="{{ $placeholder ?? 'Search…' }}" aria-label="Search">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
    @if (filled(request('q')))
        <div class="small text-muted text-nowrap">
            {{ $results->total() }} {{ Str::plural('result', $results->total()) }} for “{{ request('q') }}”
            <a href="{{ url()->current() }}" class="ms-2">Clear</a>
        </div>
    @endif
</form>
