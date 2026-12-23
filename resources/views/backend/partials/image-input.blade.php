{{--
    File input with current-image preview and live preview of the new file.
    @include('backend.partials.image-input', ['name' => 'image', 'label' => 'Image', 'current' => $detail->image ?? null, 'required' => false, 'help' => 'JPG or PNG, up to 2 MB'])
--}}
@php $inputId = $id ?? $name; @endphp
<label for="{{ $inputId }}" class="form-label">
    {{ $label }} @if (!empty($required)) <span class="text-danger">*</span> @endif
</label>
<input type="file" name="{{ $name }}" id="{{ $inputId }}" accept="{{ $accept ?? 'image/*' }}"
    class="form-control @error($name) is-invalid @enderror" @if (!empty($required)) required @endif
    onchange="(function(i){const p=document.getElementById(i.id+'-preview');if(i.files[0]){p.src=URL.createObjectURL(i.files[0]);p.closest('.current-image').classList.remove('d-none');}})(this)">
@error($name)
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
@if (!empty($help))
    <div class="form-text">{{ $help }}</div>
@endif
<div class="current-image {{ empty($current) ? 'd-none' : '' }}">
    <img id="{{ $inputId }}-preview" src="{{ !empty($current) ? asset('storage/' . $current) : '' }}" alt="Current {{ strtolower($label) }}">
</div>
