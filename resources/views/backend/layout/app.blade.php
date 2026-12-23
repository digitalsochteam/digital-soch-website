<!DOCTYPE html>
<html lang="en">
@php
    // One list drives both the sidebar and the page title
    $adminNav = [
        ['group' => null, 'route' => 'backend.dashboard', 'match' => ['backend.dashboard', 'dashboard.index'], 'icon' => 'fa-gauge', 'label' => 'Dashboard'],
        ['group' => null, 'route' => 'quote-lead-details.index', 'match' => ['quote-lead-details.*'], 'icon' => 'fa-inbox', 'label' => 'Quote Leads'],
        ['group' => 'Website', 'route' => 'slider-details.index', 'match' => ['slider-details.*'], 'icon' => 'fa-images', 'label' => 'Sliders'],
        ['group' => 'Website', 'route' => 'page-seo.index', 'match' => ['page-seo.*'], 'icon' => 'fa-magnifying-glass', 'label' => 'Page SEO'],
        ['group' => 'Website', 'route' => 'testimonial-details.index', 'match' => ['testimonial-details.*'], 'icon' => 'fa-star', 'label' => 'Testimonials'],
        ['group' => 'Website', 'route' => 'blog-details.index', 'match' => ['blog-details.*'], 'icon' => 'fa-blog', 'label' => 'Blogs'],
        ['group' => 'Services', 'route' => 'product-details.index', 'match' => ['product-details.*'], 'icon' => 'fa-box', 'label' => 'Products'],
        ['group' => 'Services', 'route' => 'package-details.index', 'match' => ['package-details.*'], 'icon' => 'fa-boxes-stacked', 'label' => 'Packages'],
        ['group' => 'Services', 'route' => 'package-subscription-details.index', 'match' => ['package-subscription-details.*'], 'icon' => 'fa-cubes', 'label' => 'Package Plans'],
        ['group' => 'Portfolio', 'route' => 'company-logo-details.index', 'match' => ['company-logo-details.*'], 'icon' => 'fa-building', 'label' => 'Logos'],
        ['group' => 'Portfolio', 'route' => 'portfolio-website-details.index', 'match' => ['portfolio-website-details.*'], 'icon' => 'fa-globe', 'label' => 'Websites'],
        ['group' => 'Portfolio', 'route' => 'portfolio-video-details.index', 'match' => ['portfolio-video-details.*'], 'icon' => 'fa-video', 'label' => 'Videos'],
        ['group' => 'Portfolio', 'route' => 'portfolio-post-details.index', 'match' => ['portfolio-post-details.*'], 'icon' => 'fa-image', 'label' => 'Posts'],
    ];
    $currentNav = collect($adminNav)->first(fn($item) => request()->routeIs(...$item['match']));
    $adminName = auth()->user()->employeeName ?: auth()->user()->loginId;
@endphp
@include('backend.layout.head')

<body class="admin-body">
    <div class="admin-shell">

        @include('backend.layout.sidebar')

        <div class="admin-main">
            @include('backend.layout.header')

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            @include('backend.layout.footer')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @yield('scripts')
</body>

</html>
