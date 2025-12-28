<div class=" max-w-6xl mx-auto px-8 xl:px-0">
    <x-h1>Frisch geliefert</x-h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 mb-16">

        @foreach ($products as $product)
            <div class="bg-white border border-gray-200 rounded-lg shadow flex flex-col lg:flex-row hover:bg-gray-50 duration-100">
                <div class="lg:w-1/2 grow">
                    <a href="{{ route('shop.show', $product->slug) }}">
                        <img class="lg:rounded-l-lg max-lg:rounded-t-lg w-full h-full object-cover"
                            src="/img/{{ $product->picture_path }}" alt="{{ $product->title }}" />
                    </a>
                </div>
                <div class="lg:w-1/2 flex flex-col">
                    <div class="grow border-b p-5">
                        <h2 class="text-2xl text-green-700 font-roboto mb-4">{{ $product->title }}</h2>
                        <p class="text-lg">{{ $product->short_description }}</p>
                    </div>
                    <div class="p-5 flex justify-between">
                        Preis: {{ number_format($product->price, 2) }} CHF für {{ $product->quantity }}
                        <x-add-to-cart-simple :product="$product" />
                    </div>
                    <div x-data="{ open: false }">
                        <div x-show="open"
                            x-text="message" 
                            x-transition
                            x-on:note.window="
                                open = true;
                                message = $event.detail.message;
                                setTimeout(() => {open = false}, 3000)"
                            class="fixed bottom-10 right-16 bg-custom-green text-white rounded-lg px-2 py-1">
                        </div>
                    </div>
                </div>

            </div>
        @endforeach

    </div>
</div>
