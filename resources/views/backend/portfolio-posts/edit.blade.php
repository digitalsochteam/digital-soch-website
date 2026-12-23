@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Portfolio Post', 'back' => route('portfolio-post-details.index')])

    <form action="{{ route('portfolio-post-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.portfolio-posts.form', ['edit' => true])
    </form>
@endsection
