<div class="flex items-center bg-green-700 px-4 py-2 gap-x-8 rounded-lg relative">
    <div class="flex items-center gap-x-2">
        <div wire:click="dec()">
            <x-heroicon-o-minus-circle class="w-6 text-white" />
        </div>

        <div class="text-lg text-green-700 border border-green-700">
            <input wire:model="quantity" type="text" class="rounded-lg w-12 h-8 text-center p-0">
        </div>
        <div wire:click="inc()">
            <x-heroicon-o-plus-circle class="w-6 text-white" />
        </div>
    </div>

    <div wire:click="addToCart({{ $product->id }})"
        class="cursor-pointer flex text-white items-center text-lg hover:text-green-300">
        <div>In den Warenkorb</div>
        <x-heroicon-o-shopping-cart class="w-8" />
    </div>
    <div x-data="{ open: false }">
        <div x-show="open"
            x-text="message" 
            x-transition
            x-on:note.window="
                open = true;
                message = $event.detail.message;
                setTimeout(() => {open = false}, 3000)"
            class="absolute left-30 right-0 top-16 bg-custom-green text-white rounded-lg px-2 py-1">
        </div>
    </div>
</div>