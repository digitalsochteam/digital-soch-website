{{--
    Load a rich text editor only on pages that use it.
    @include('backend.partials.editors', ['editor' => 'summernote'])   // product description (.summernote)
    @include('backend.partials.editors', ['editor' => 'ckeditor', 'selector' => '#description'])
--}}
@if (($editor ?? '') === 'summernote')
    @push('styles')
        <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/css/backend.css') }}">
    @endpush
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
        <script>
            $(function() {
                $('.summernote').summernote({
                    height: 300,
                    placeholder: 'Write your content here...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                        ['misc', ['fullscreen', 'codeview', 'undo', 'redo']]
                    ],
                    fontSizes: ['8', '9', '10', '11', '12', '14', '16', '18', '24', '36', '48'],
                    codeviewFilter: true,
                    codeviewIframeFilter: true,
                });
            });
        </script>
    @endpush
@elseif (($editor ?? '') === 'ckeditor')
    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.2/classic/ckeditor.js"></script>
        <script>
            ClassicEditor.create(document.querySelector(@js($selector ?? '#description')), {
                toolbar: ['undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'link', '|', 'bulletedList', 'numberedList', '|',
                    'blockQuote', 'insertTable', 'mediaEmbed'],
                mediaEmbed: { previewsInData: true }
            }).catch(error => console.error(error));
        </script>
    @endpush
@endif
