@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Plan', 'subtitle' => $detail->title, 'back' => route('package-subscription-details.index')])

    <form action="{{ route('package-subscription-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.package-subscription.form', ['edit' => true])
    </form>
@endsection
