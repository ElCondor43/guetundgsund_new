<div class=" max-w-6xl mx-auto">
    <x-h1>Produkt hinzufügen</x-h1>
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
                <x-form.textarea wire:model="form.longDescription" id="description"></x-form.textarea>
            </div>
            <x-form.error name="form.longDescription" />
        </div>

        <div class="flex flex-col md:flex-row gap-4 justify-between">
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
        <div class="mb-4 flex flex-col md:flex-row gap-4">
            <div>
                <x-form.label>Bild</x-form.label>
                <x-form.input wire:model="form.picture" type="file" class="border" />
                <x-form.error name="form.picture" />
            </div>
            <div>
                @if ($form->picture)
                    <div class="mt-8 rounded-md w-1/2">
                        <img src="{{ $form->picture->temporaryUrl() }}" class="rounded-md">
                    </div>
                @endif
            </div>
        </div>
        {{-- Speichern --}}
        <div class="flex gap-4 my-8">
            <x-button.button-submit text='Speichern' />
            <x-button.button-cancel text='Abbrechen' route='products.index' />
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
            .create(document.querySelector('#description'), {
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
