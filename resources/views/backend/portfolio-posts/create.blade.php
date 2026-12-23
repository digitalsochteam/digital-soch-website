@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Portfolio Post', 'back' => route('portfolio-post-details.index')])

    <form action="{{ route('portfolio-post-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.portfolio-posts.form')
    </form>
@endsection
