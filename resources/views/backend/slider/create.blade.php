@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Slider', 'back' => route('slider-details.index')])

    <form action="{{ route('slider-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.slider.form')
    </form>
@endsection
