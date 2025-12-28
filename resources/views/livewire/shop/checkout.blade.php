<div class=" max-w-4xl mx-auto px-8 xl:px-0">
    <x-h1>Ihr Warenkorb</x-h1>

    @if (count($carts))


        <table class="my-10 w-full">
            <thead class="border-b-2 border-black">
                <tr>
                    <td class=" px-2 py-1"><x-h3>Anzahl</x-h3></td>
                    <td class=" px-2 py-1"><x-h3>Artikel</x-h3></td>
                    <td class=" px-2 py-1"><x-h3>Preis / Stk.</x-h3></td>
                    <td class=" px-2 py-1"><x-h3>Preis gesamt</x-h3></td>
                </tr>
            </thead>
            <tbody class="text-gray-800">
                @foreach ($carts as $cart)
                    <tr class="border-b odd:bg-white even:bg-slate-50">
                        <td class=" px-2 py-4 flex gap-x-4">
                            <div wire:click="dec({{ $cart->id }})">
                                <x-heroicon-o-minus-circle class="w-6 text-green-700" />
                            </div>
                            <div class="w-4 text-center">{{ $cart->quantity }}</div>
                            <div wire:click="inc({{ $cart->id }})">
                                <x-heroicon-o-plus-circle class="w-6 text-green-700" />
                            </div>
                            <div wire:click="delete({{ $cart->id }})">
                                <x-heroicon-o-trash class="w-6 text-red-700" />
                            </div>
                        </td>
                        <td class=" px-2 py-1">{{ $cart->product_name }}</td>
                        <td class=" px-2 py-1">CHF {{ number_format($cart->price, 2) }}</td>
                        <td class=" px-2 py-1">CHF {{ number_format($cart->price * $cart->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <x-h2 class="mb-4">Übersicht</x-h2>

        <table class="w-full mb-8">
            <tr class="border-b">
                <td class="py-2">Preis für alle Artikel:</td>
                <td>CHF {{ number_format($total, 2) }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2">
                    Versandkosten: <br>
                    <small>(Ab CHF 50.00 Bestellwert inbegriffen)</small>
                </td>
                <td class="py-2 align-top">CHF {{ number_format($shippingCosts, 2) }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2">
                    <span class="font-bold">Total:</span><br>
                    <small class="">(Inklusive CHF {{ number_format($amountMwst, 2) }} MwSt.
                        {{ $mwst }}%)</small>
                </td>
                <td class="font-bold py-2 align-top">CHF {{ number_format($total + $shippingCosts, 2) }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2">Zahlungskonditionen:</td>
                <td>Per Rechnung innerhalb von 30 Tagen nach Erhalt oder per Twint vor Versand</td>
            </tr>
        </table>

        <x-h2 class="mb-4">Name und Adresse</x-h2>

        <form class="mb-8">
            {{-- Name --}}
            <div class="mb-4">
                <x-form.input-icon placeholder="Name / Vorname" wire:model="name">
                    <x-heroicon-s-user class="w-5 text-green-700" />
                </x-form.input-icon>
                <x-form.error name="name" />
            </div>
            <div class="flex justify-between gap-x-12 mb-4">
                <div class="grow">
                    {{-- Email --}}
                    <x-form.input-icon placeholder="Email" wire:model="email">
                        <x-heroicon-s-envelope class="w-5 text-green-700" />
                    </x-form.input-icon>
                    <x-form.error name="email" />
                </div>
                <div class="grow">
                    {{-- Telefon --}}
                    <x-form.input-icon placeholder="Telefon" wire:model="phone">
                        <x-heroicon-s-phone class="w-5 text-green-700" />
                    </x-form.input-icon>
                    <x-form.error name="phone" />
                </div>
            </div>
            {{-- Strasse --}}
            <div class="mb-4">
                <x-form.input-icon placeholder="Strasse / Nr" wire:model="address">
                    <x-heroicon-s-home class="w-5 text-green-700" />
                </x-form.input-icon>
                <x-form.error name="address" />
            </div>
            <div class="flex gap-x-12 mb-4">
                <div class="grow">
                    {{-- PLZ --}}
                    <x-form.input-icon placeholder="PLZ" wire:model="zip">
                        <x-heroicon-s-home class="w-5 text-green-700" />
                    </x-form.input-icon>
                    <x-form.error name="zip" />
                </div>
                <div class="grow">
                    {{-- Ort --}}
                    <x-form.input-icon placeholder="Ort" wire:model="place">
                        <x-heroicon-s-home class="w-5 text-green-700" />
                    </x-form.input-icon>
                    <x-form.error name="place" />
                </div>
            </div>
            {{-- AGB --}}
            <div>
                <x-form.radio wire:model.live="form.active" value="true">Ich habe die <span
                        class=" text-custom-green cursor-pointer" data-modal-target="default-modal"
                        data-modal-toggle="default-modal">Geschäftsbedingungen</span> gelesen und stimme ihnen
                    zu</x-form.radio>
                <x-form.error name="form.active" />
            </div>

        </form>
    @else
        <x-p class="text-center">Ihr Warenkorb ist leer</x-p>
    @endif

    <!-- Modal -->
    <div id="default-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-4xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <x-h3>
                        Allgemeine Geschäftsbedingungen (AGB) von Guet und Gsund by Sylvia Christ
                    </x-h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                        data-modal-hide="default-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <x-agb />
                <!-- Modal footer -->
                <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b">

                    <x-button data-modal-hide="default-modal">Einverstanden</x-button>

                </div>

            </div>
        </div>
    </div>
</div>
