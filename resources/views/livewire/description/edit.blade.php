<div class=" max-w-6xl mx-auto">
    <x-h1>Beschreibung zu {{ $product->title }} ändern</x-h1>
    {{-- Form Add Description --}}
    <form wire:submit="updateDescription" class="">
        {{-- Description Title --}}
        <div class="mb-4">
            <x-form.label>Titel</x-form.label>
            <x-form.input wire:model="title" />
            <x-form.error name="title" />
        </div>
        {{-- Description Content --}}
        <div class="mb-4">
            <x-form.label>Inhalt</x-form.label>
            <div wire:ignore class="prose max-w-none">
                <x-form.textarea wire:model="content"
                    id="content">{{ $content}}</x-form.textarea>
            </div>
            <x-form.error name="content" />
        </div>
        {{-- Speichern --}}
        <div class="flex gap-4 my-8">
            <x-button.button-submit text='Speichern' />
            <x-button.button-cancel text='Abbrechen' route='products.show' parameter="{{ $product->id }}" />
        </div>
    </form>
</div>

@push('scripts')
    <script>
        const {
            ClassicEditor,
            Heading,
            Essentials,
            Bold,
            Italic,
            List,
            Table,
            Paragraph
        } = CKEDITOR;

        ClassicEditor
            .create(document.querySelector('#content'), {
                plugins: [Heading, Essentials, Bold, Italic, List, Table, Paragraph],
                toolbar: [
                    'heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', '|', 'insertTable', '|', 'undo', 'redo'
                ]
            })
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    @this.set('content', editor.getData());
                })
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
