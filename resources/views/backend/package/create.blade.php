@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Package', 'back' => route('package-details.index')])

    <form action="{{ route('package-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.package.form')
    </form>
@endsection
