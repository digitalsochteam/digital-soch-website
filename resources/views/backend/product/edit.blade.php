@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Product', 'subtitle' => $detail->product ?: $detail->subcategory, 'back' => route('product-details.index')])

    <form action="{{ route('product-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.product.form', ['edit' => true])
    </form>
@endsection

@include('backend.partials.editors', ['editor' => 'summernote'])
