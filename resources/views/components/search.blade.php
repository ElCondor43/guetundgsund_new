<div class="relative text-sm text-gray-800">
    <div class="absolute pl-2 left-0 top-0 bottom-0 flex items-center pointer-events-none text-gray-500">
        <x-heroicon-o-magnifying-glass class="w-5 text-green-700" />
    </div>

    <input wire:model.live="search" type="text" placeholder="Search...."
        class="block w-full rounded-lg border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 bg-white">
</div>
