@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Logo', 'back' => route('company-logo-details.index')])

    <form action="{{ route('company-logo-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.company.form')
    </form>
@endsection
