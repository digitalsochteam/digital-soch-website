{{-- Fixed on desktop, slide-in panel on mobile (Bootstrap offcanvas-lg) --}}
<aside class="admin-sidebar offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" id="adminSidebar"
    aria-label="Admin navigation">
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('backend.dashboard') }}" class="admin-sidebar-brand flex-grow-1">Digital Soch</a>
        <button type="button" class="btn-close btn-close-white d-lg-none me-3" data-bs-dismiss="offcanvas"
            data-bs-target="#adminSidebar" aria-label="Close menu"></button>
    </div>

    <nav class="admin-nav">
        @php $lastGroup = false; @endphp
        @foreach ($adminNav as $item)
            @if ($item['group'] !== $lastGroup && $item['group'])
                <div class="admin-nav-label">{{ $item['group'] }}</div>
            @endif
            @php
                $lastGroup = $item['group'];
                $active = request()->routeIs(...$item['match']);
            @endphp
            <a href="{{ route($item['route']) }}" class="{{ $active ? 'active' : '' }}"
                @if ($active) aria-current="page" @endif>
                <i class="fa-solid {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="admin-user d-flex align-items-center gap-2">
        <span class="admin-avatar">{{ strtoupper(mb_substr($adminName, 0, 1)) }}</span>
        <div class="min-w-0">
            <div class="small fw-semibold text-truncate">{{ $adminName }}</div>
            <div class="small" style="color: var(--admin-sidebar-text)">Admin</div>
        </div>
    </div>
</aside>
