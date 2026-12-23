{{--
    Page title with optional subtitle, back link and primary action.
    @include('backend.partials.page-header', [
        'title' => 'Blogs', 'subtitle' => '12 posts',
        'back' => route('blog-details.index'),                         // optional
        'action' => ['label' => 'Add Blog', 'url' => route('blog-details.create')],  // optional
    ])
--}}
<div class="page-header">
    <div class="min-w-0">
        @isset($back)
            <a href="{{ $back }}" class="small text-decoration-none d-inline-block mb-1">
                <i class="fa-solid fa-arrow-left me-1"></i>Back
            </a>
        @endisset
        <h1>{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($action)
        <a href="{{ $action['url'] }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i>{{ $action['label'] }}
        </a>
    @endisset
</div>
