<div class=" max-w-6xl mx-auto">

    <x-h1>Produkte verwalten</x-h1>

    <div class="flex justify-end mb-8 gap-8 bg-slate-100 p-4">
        <x-button.button-edit route='products.create'>Produkt
            hinzufügen</x-button.button-edit>
    </div>
    
    <div class="flex gap-x-8">
        <div class=" grow">
            <x-search />
        </div>
        <div>
            <x-filter :categories="$categories" />
        </div>
    </div>

    <table class="my-10 w-full">
        <thead class="font-bold bg-slate-200">
            <tr>
                <td class=" px-2 py-1">Name</td>
                <td class=" px-2 py-1">Kategorie</td>
                <td class=" px-2 py-1 text-center">Veröffentlicht</td>
                <td class=" px-2 py-1"></td>
            </tr>
        </thead>
        <tbody class="text-gray-800">
            @foreach ($products as $product)
                <tr class="hover:bg-slate-100 border-b odd:bg-white even:bg-slate-50">
                    <td class=" px-2 py-1">{{ $product->title }}</td>
                    <td class=" px-2 py-1">{{ $product->category->name }}</td>
                    <td class=" px-2 py-1 text-center">
                        <span class="rounded-full text-xs uppercase py-0.5 px-2 border {{ $product->active == 'true' ? 'bg-green-100' : 'bg-red-100' }}">{{ $product->active == 'true' ? 'Ja' : 'Nein' }}</span>
                    </td>
                    <td>
                        <div class="flex justify-center">
                            <div x-data="{
                                open: false,
                                toggle() {
                                    if (this.open) {
                                        return this.close()
                                    }
                            
                                    this.$refs.button.focus()
                            
                                    this.open = true
                                },
                                close(focusAfter) {
                                    if (!this.open) return
                            
                                    this.open = false
                            
                                    focusAfter && focusAfter.focus()
                                }
                            }" x-on:keydown.escape.prevent.stop="close($refs.button)"
                                x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                                x-id="['dropdown-button']" class="relative">
                                <!-- Button -->
                                <button x-ref="button" x-on:click="toggle()" :aria-expanded="open"
                                    :aria-controls="$id('dropdown-button')" type="button"
                                    class="flex items-center gap-2 px-5 py-2.5">
                                    <x-heroicon-o-ellipsis-horizontal class="w-6" />
                                </button>

                                <!-- Panel -->
                                <div x-ref="panel" x-show="open" x-transition.origin.top.left
                                    x-on:click.outside="close($refs.button)" :id="$id('dropdown-button')"
                                    style="display: none;"
                                    class="absolute -left-20 w-40 rounded-md bg-white shadow-md z-10 border">

                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2 text-left text-sm hover:bg-gray-50 disabled:text-gray-500">
                                        Details anzeigen
                                    </a>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2 text-left text-sm hover:bg-gray-50 disabled:text-gray-500">
                                        Produkt bearbeiten
                                    </a>

                                    <a href="#" wire:click="deleteProduct({{ $product->id }})"
                                        wire:confirm="Bist Du sicher, dass Du das Produkt {{ $product->title }} löschen willst?"
                                        class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2 text-left text-sm hover:bg-gray-50 disabled:text-gray-500">
                                        <span class="text-red-600">Produkt löschen</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="py-4 flex justify-between items-center">
        <div class="text-gray-700 text-sm">
            Anzahl Produkte: {{ \Illuminate\Support\Number::format($products->total()) }}
        </div>
        {{ $products->links('livewire.product.pagination') }}
    </div>
</div>
