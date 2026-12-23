@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', [
        'title' => 'Edit SEO: ' . $detail->label(),
        'subtitle' => url($detail->path()),
        'back' => route('page-seo.index'),
    ])

    <form action="{{ route('page-seo.update', $detail->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="admin-card form-card">
            <div class="form-section">
                <div class="mb-3">
                    <label for="meta_title" class="form-label">SEO Title</label>
                    <input type="text" name="meta_title" id="meta_title" maxlength="255"
                        class="form-control @error('meta_title') is-invalid @enderror"
                        value="{{ old('meta_title', $detail->meta_title) }}">
                    @error('meta_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Shown in the browser tab and Google results. Leave empty to use the default site title.</div>
                </div>
                <div>
                    <label for="meta_tags" class="form-label">SEO Meta Tags</label>
                    <textarea name="meta_tags" id="meta_tags" rows="16"
                        class="form-control font-monospace small @error('meta_tags') is-invalid @enderror">{{ old('meta_tags', $detail->meta_tags) }}</textarea>
                    @error('meta_tags')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">HTML added to the page's &lt;head&gt;: description, canonical, Open Graph and similar tags. Leave empty for none.</div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('page-seo.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </form>
@endsection
