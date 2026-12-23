@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Blog', 'back' => route('blog-details.index')])

    <form action="{{ route('blog-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.blog.form')
    </form>
@endsection

@include('backend.partials.editors', ['editor' => 'ckeditor', 'selector' => '#description'])
