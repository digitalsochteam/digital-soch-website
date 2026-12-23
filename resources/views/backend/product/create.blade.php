@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Add Product', 'back' => route('product-details.index')])

    <form action="{{ route('product-details.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('backend.product.form')
    </form>
@endsection

@include('backend.partials.editors', ['editor' => 'summernote'])
