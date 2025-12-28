<div class=" max-w-6xl mx-auto px-8 xl:px-0">

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- Produkt --}}
    <div class="grid md:grid-cols-12 my-8 gap-8 lg:gap-16">
        <div class="md:col-span-8">
            <div class="flex flex-col h-full">
                <h1 class="text-4xl text-green-700 font-roboto mb-4">{{ $product->title }}</h1>
                <div class="flex gap-x-4 mb-8">
                    <x-label>
                        <div class="flex gap-x-2">
                            <x-icon.banknotes /> {{ number_format($product->price, 2) }} CHF
                        </div>
                    </x-label>
                    <x-label>
                        <div class="flex gap-x-2">
                            <x-icon.scale /> {{ $product->quantity }}
                        </div>
                    </x-label>
                    <x-label>
                        <div class="flex gap-x-2">
                            <x-icon.tag /> {{ $product->category->name }}
                        </div>
                    </x-label>
                </div>
                <div class="text-lg">
                    {{ $product->short_description }}
                </div>
                <div class="text-lg grow mb-8 prose-h2:text-green-700 prose-h2:font-roboto prose-h2:text-3xl prose-h2:mt-8 prose-h2:mb-2">
                    {!! $product->long_description !!}
                </div>
                <div class="flex">
                    <x-add-to-cart :product="$product" />
                </div>
            </div>
        </div>
        <div class="md:col-span-4 row-start-1 md:col-start-9">
            <img class="rounded-lg w-full" src="/img/{{ $product->picture_path }}" alt="">
        </div>
    </div>

    {{-- Beschreibungen --}}

    @if (count($product->descriptions))

    <div class="mb-4 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-center" id="default-tab" data-tabs-toggle="#default-tab-content" role="tablist" data-tabs-active-classes="bg-green-100" data-tabs-inactive-classes="text-green-700">
            @foreach ($product->descriptions as $description)
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 rounded-t-lg text-lg" id="tab-{{ $description->id }}" data-tabs-target="#description{{ $description->id }}" type="button" role="tab" aria-controls="{{ $description->id }}" aria-selected="false">{{ $description->title }}</button>
            </li>
            @endforeach
            
        </ul>
    </div>
    <div id="default-tab-content">
        @foreach ($product->descriptions as $description)
        <div class="hidden p-4" id="description{{ $description->id }}" role="tabpanel" aria-labelledby="tab-{{ $description->id }}">
            <div class="prose text-lg">
                <p class="">{!! $description->content !!}</p>
            </div>
        </div>
        @endforeach
    </div>

    @endif
    
</div>
