@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Portfolio Video', 'back' => route('portfolio-video-details.index')])

    <form action="{{ route('portfolio-video-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.portfolio-videos.form')
    </form>
@endsection
