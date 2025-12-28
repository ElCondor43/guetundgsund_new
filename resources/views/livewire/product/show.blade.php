<div class=" max-w-6xl mx-auto pb-10">
    <x-h1>Produkte Details</x-h1>

    <div class="flex justify-end mb-8 gap-8 bg-slate-100 p-4">
        <x-button.button-edit route='products.edit' parameter='{{ $product->id }}'>Produkt
            bearbeiten</x-button.button-edit>
    </div>

    <div class="flex mb-8 gap-x-12">

        <div class="w-full flex flex-col">
            <x-h2 class="mb-4">{{ $product->title }}</x-h2>
            <x-p>{{ $product->short_description }}</x-p>
            <div class="prose grow">
                <x-p>{!! $product->long_description !!}</x-p>
            </div>

            <div class="flex gap-4">
                <x-label>Preis: {{ number_format($product->price, 2) }} CHF</x-label>
                <x-label>Menge: {{ $product->quantity }}</x-label>
                <x-label>Kategorie: {{ $product->category->name }}</x-label>
                <x-label>Veröffentlicht: {{ $product->active == 'true' ? 'Ja' : 'Nein' }}</x-label>
            </div>
        </div>

        <div class="w-96">
            <img class="rounded-lg" src="/img/{{ $product->picture_path }}" alt="{{ $product->title }}">
        </div>
    </div>

    <x-separator class="mb-8" />

    <div class="flex justify-end mb-8 gap-8 bg-slate-100 p-4">
        <x-button.button-add route="descriptions.create" parameter="{{ $product->id }}">Beschreibung
            hinzufügen</x-button.button-add>
    </div>

    <x-h2 class="mb-4">Beschreibungen</x-h2>

    <div class=" bg-white rounded-lg">
        @if (count($product->descriptions))
            <div class="mb-4 border-b border-green-600">
                <ul class="flex flex-wrap -mb-px text-center list-none" id="default-tab"
                    data-tabs-toggle="#default-tab-content" role="tablist">
                    @foreach ($product->descriptions->sortBy('order') as $description)
                        <li wire:key="$description->id" class="me-2 border-x-2" role="presentation">
                            <button class="inline-block p-4 rounded-t-lg" id="description-{{ $description->id }}-tab"
                                data-tabs-target="#description-{{ $description->id }}" type="button" role="tab"
                                aria-controls="{{ $description->title }}"
                                aria-selected="false">{{ $description->title }}</button>
                            <div class="flex justify-center gap-x-4 items-center mb-4">
                                <a href="#" class="text-red-700"
                                    wire:click="deleteDescription({{ $description }})"
                                    wire:confirm="Bist Du sicher, dass Du die Beschreibung {{ $description->title }} löschen willst?">
                                    <x-heroicon-o-trash class="w-6 text-red-700" />

                                </a>
                                <a href="{{ route('descriptions.edit', $description->id) }}">
                                    <x-heroicon-o-pencil-square class="w-6 text-green-700" />
                                </a>
                                @unless (count($product->descriptions) < 2)
                                    <div class="text-xl">
                                        @if ($description->order > 1)
                                            <a wire:click.prevent="orderUp({{ $description }})" href="#">&larr;</a>
                                        @endif
                                        @if ($description->order < $product->descriptions->max('order'))
                                            <a wire:click.prevent="orderDown({{ $description }})"
                                                href="#">&rarr;</a>
                                        @endif
                                    </div>
                                @endunless
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div id="default-tab-content">
                @foreach ($product->descriptions as $description)
                    <div class="hidden p-4 rounded-lg" id="description-{{ $description->id }}" role="tabpanel"
                        aria-labelledby="{{ $description->id }}-tab">
                        <div class="prose">
                            <p class="text-sm text-gray-500">{!! $description->content !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div>Keine Beschreibung vorhanden</div>
        @endif
    </div>
</div>
