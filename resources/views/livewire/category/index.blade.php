<div class=" max-w-2xl mx-auto">

    <x-h1>Kategorien</x-h1>

    <div class="font-bold ps-2">Name</div>

    <x-separator />

    @foreach ($categories as $category)
        <div wire:key="{{ $category->id }}" class="hover:bg-green-100 flex gap-x-4 items-center">
            @if ($categoryToEdit == $category->id)
                <div class="w-60">
                    <form wire:submit="updateCategory({{ $category }})">
                        <input wire:model="newCategoryName" autofocus type="text"
                            class="bg-gray-100 py-1 border-none ps-2 outline-1">
                    </form>
                </div>
                <div wire:click="cancel">
                    <x-heroicon-o-x-circle class="w-6 text-red-700" />
                </div>
                <x-form.error name="newCategoryName" />
            @else
                <div class="w-60 py-1 ps-2">{{ $category->name }}</div>
                <div wire:click="editCategory({{ $category }})">
                    <x-heroicon-o-pencil-square class="w-6 text-green-700" />
                </div>
            @endif
            <div>
                <div wire:click="deleteCategory({{ $category }})"
                    wire:confirm="Bist Du sicher dass Du Kategorie {{ $category->name }} löschen willst?">
                    <x-heroicon-o-trash class="w-6 text-red-700" />
                </div>
            </div>
        </div>
    @endforeach

    <x-separator />

    <x-h2 class="mt-8 mb-4">Kategorie hinzufügen</x-h2>

    <form wire:submit="addCategory">
        <label class="block">
            <span class="text-gray-700">Name</span>
            <input type="text" wire:model="name"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-1 focus:ring-blue-kcs"
                placeholder="" />
        </label>
        <x-form.error name="name" />
    </form>
</div>
