<div class=" max-w-6xl mx-auto">
    <x-h1>Produkt bearbeiten: {{ $form->product->title }}</x-h1>
    {{-- Form Add Product --}}
    <form wire:submit="saveProduct" class="">
        {{-- Title --}}
        <div class="mb-4">
            <x-form.label>Titel</x-form.label>
            <x-form.input wire:model="form.title" />
            <x-form.error name="form.title" />
        </div>
        {{-- Short Description --}}
        <div class="mb-4">
            <x-form.label>Kurze Beschreibung</x-form.label>
            <x-form.textarea wire:model="form.shortDescription"></x-form.textarea>
            <x-form.error name="form.shortDescription" />
        </div>
        {{-- Long Description --}}
        <div class="mb-4">
            <x-form.label>Details</x-form.label>
            <div wire:ignore class="prose max-w-none">
                <x-form.textarea wire:model="form.longDescription"
                    id="longDescription">{{ $form->longDescription }}</x-form.textarea>
            </div>
            <x-form.error name="form.longDescription" />
        </div>

        <div class="flex flex-col md:flex-row gap-4 mb-4 justify-between">
            {{-- Aktiv --}}
            <div>
                <x-form.label>Aktiv</x-form.label>
                <x-form.radio wire:model.live="form.active" value="true">Ja</x-form.radio>
                <x-form.radio wire:model.live="form.active" value="false">Nein</x-form.radio>
                <x-form.error name="form.active" />

            </div>
            {{-- Kategorie --}}
            <div>
                <x-form.label>Kategorien</x-form.label>
                @foreach ($categories as $category)
                    <x-form.radio wire:model.live="form.category"
                        value="{{ $category->id }}">{{ $category->name }}</x-form.radio>
                @endforeach

                <x-form.error name="form.category" />
            </div>
            {{-- Price --}}
            <div class="mb-4">
                <x-form.label>Preis</x-form.label>
                <x-form.input wire:model="form.price" />
                <x-form.error name="form.price" />
            </div>
            {{-- Quantity --}}
            <div class="mb-4">
                <x-form.label>Menge</x-form.label>
                <x-form.input wire:model="form.quantity" />
                <x-form.error name="form.quantity" />
            </div>
        </div>
        {{-- Bild Rezept --}}
        <div class="mb-4">
            <x-form.label>Aktuelles Bild</x-form.label>
            <img class=" w-96" src="/img/{{ $form->picture }}" alt="{{ $form->product->title }}">
        </div>

        <x-form.label>Neues Bild</x-form.label>
        <x-form.input wire:model="form.newPicture" type="file" class="border" />
        <x-form.error name="form.newPicture" />

        @if ($form->newPicture)
            <div class="mt-8 rounded-md w-1/2">
                <img class=" w-96" src="{{ $form->newPicture->temporaryUrl() }}" class="rounded-md">
            </div>
        @endif

        {{-- Speichern --}}
        <div class="flex gap-4 my-8">
            <x-button.button-submit text='Speichern' />
            <x-button.button-cancel route="products.show" parameter="{{ $form->id }}" text='Abbrechen' />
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
            .create(document.querySelector('#longDescription'), {
                plugins: [Heading, Essentials, Bold, Italic, List, Table, Paragraph],
                toolbar: [
                    'heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', '|', 'insertTable', '|',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    @this.set('form.longDescription', editor.getData());
                })
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
