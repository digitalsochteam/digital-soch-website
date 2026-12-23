{{-- @include('backend.partials.delete-button', ['url' => route('blog-details.destroy', $detail->id), 'confirm' => 'Delete this blog?']) --}}
<form action="{{ $url }}" method="POST" class="d-inline" onsubmit="return confirm(@js($confirm ?? 'Delete this item?'))">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete">
        <i class="fa-solid fa-trash"></i>
    </button>
</form>
