@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Portfolio Website', 'back' => route('portfolio-website-details.index')])

    <form action="{{ route('portfolio-website-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.portfolio-websites.form')
    </form>
@endsection
