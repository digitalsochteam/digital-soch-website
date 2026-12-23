@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Portfolio Website', 'subtitle' => $detail->website_name, 'back' => route('portfolio-website-details.index')])

    <form action="{{ route('portfolio-website-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.portfolio-websites.form', ['edit' => true])
    </form>
@endsection
