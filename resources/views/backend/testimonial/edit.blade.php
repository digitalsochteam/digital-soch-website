@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Testimonial', 'subtitle' => $detail->name, 'back' => route('testimonial-details.index')])

    <form action="{{ route('testimonial-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.testimonial.form', ['edit' => true])
    </form>
@endsection
