@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Logo', 'subtitle' => $detail->name, 'back' => route('company-logo-details.index')])

    <form action="{{ route('company-logo-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.company.form', ['edit' => true])
    </form>
@endsection
