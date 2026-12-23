@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Package', 'subtitle' => $detail->title, 'back' => route('package-details.index')])

    <form action="{{ route('package-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.package.form', ['edit' => true])
    </form>
@endsection
