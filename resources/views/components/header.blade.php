<header class="bg-light-gray">
    <nav>
        <div class="max-w-screen-xl flex flex-wrap items-center mx-auto p-2 gap-x-8">
            <a href="/" wire:navigate class="flex items-center space-x-3 rtl:space-x-reverse grow">
                <img src="/img/logo-header.png" class="h-20" alt="Guet und Gsund Logo" />
            </a>
            <button data-collapse-toggle="navbar-default" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
                aria-controls="navbar-default" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
            <div class="hidden w-full lg:block lg:w-auto" id="navbar-default">
                <ul
                    class="font-medium flex flex-col p-4 lg:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 lg:flex-row lg:space-x-8 rtl:space-x-reverse lg:mt-0 lg:border-0 lg:bg-[#f7f4f4]">
                    <li class="list-none">
                        <a href="{{ route('angebote.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Angebote</a>
                    </li>
                    <li class="list-none">
                        <a href="{{ route('rezepte.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Rezepte</a>
                    </li>
                    <li class="list-none">
                        <a href="{{ route('shop.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Shop</a>
                    </li>
                    <li class="list-none">
                        <a href="{{ route('uebermich.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Über
                            mich</a>
                    </li>
                    <li class="list-none">
                        <a href="{{ route('preise.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Preise</a>
                    </li>
                    <li class="list-none">
                        <a href="{{ route('kontakt.index') }}" wire:navigate
                            class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Kontakt</a>
                    </li>
                </ul>
            </div>
            <div class="relative">
                <a href="{{ route('shop.checkout') }}" wire:navigate>
                    <x-heroicon-o-shopping-cart class="w-8" />
                    <div
                        class="absolute -top-3 left-4 border border-green-700 w-6 h-6 rounded-full text-center bg-white">
                        {{ \App\Models\Cart::where('customer_id', '=', session('cartId'))->count() }}</div>
                </a>
            </div>
        </div>
    </nav>

    <div class="bg-gray-200">
        <div class="max-w-screen-xl mx-auto py-2">
            <div class="flex justify-end gap-x-8 items-center">
                <div class="text-lg font-semibold">
                    Verwaltung:
                </div>
                <div>
                    <a href="{{ route('products.index') }}" wire:navigate
                        class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Produkte</a>
                </div>
                <div>
                    <a href="{{ route('categories.index') }}" wire:navigate
                        class="block py-2 px-3 text-green-800 text-lg rounded hover:bg-gray-100 lg:hover:bg-transparent lg:border-0 lg:hover:text-gray-800 lg:p-0">Kategorien</a>
                </div>
            </div>
        </div>
    </div>
</header>
