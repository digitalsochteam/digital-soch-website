@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Testimonial', 'back' => route('testimonial-details.index')])

    <form action="{{ route('testimonial-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.testimonial.form')
    </form>
@endsection
