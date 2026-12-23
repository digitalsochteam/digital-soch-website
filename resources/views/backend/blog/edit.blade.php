@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Blog', 'subtitle' => $detail->title, 'back' => route('blog-details.index')])

    <form action="{{ route('blog-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.blog.form', ['edit' => true])
    </form>
@endsection

@include('backend.partials.editors', ['editor' => 'ckeditor', 'selector' => '#description'])
