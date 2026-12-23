<header class="admin-topbar d-flex align-items-center justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center gap-2 min-w-0">
        <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar"
            aria-controls="adminSidebar" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="fw-semibold text-truncate">{{ $currentNav['label'] ?? 'Admin' }}</span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <a href="{{ url('/') }}" target="_blank" class="text-decoration-none small d-none d-sm-inline">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>View website
        </a>
        <div class="dropdown">
            <button class="btn btn-link p-0 d-flex align-items-center gap-1 text-decoration-none" type="button"
                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                <span class="admin-avatar">{{ strtoupper(mb_substr($adminName, 0, 1)) }}</span>
                <i class="fa-solid fa-chevron-down small text-secondary"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><span class="dropdown-item-text small text-muted text-truncate d-block" style="max-width: 220px">{{ $adminName }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
