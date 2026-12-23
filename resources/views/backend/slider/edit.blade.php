@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Slider', 'subtitle' => $detail->title, 'back' => route('slider-details.index')])

    <form action="{{ route('slider-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.slider.form', ['edit' => true])
    </form>
@endsection
