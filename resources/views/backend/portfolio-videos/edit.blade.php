@extends('backend.layout.app')

@section('content')
    @include('backend.partials.page-header', ['title' => 'Edit Portfolio Video', 'subtitle' => $detail->company_name, 'back' => route('portfolio-video-details.index')])

    <form action="{{ route('portfolio-video-details.update', $detail->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('backend.portfolio-videos.form', ['edit' => true])
    </form>
@endsection
