@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Plan', 'back' => route('package-subscription-details.index')])

    <form action="{{ route('package-subscription-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.package-subscription.form')
    </form>
@endsection
