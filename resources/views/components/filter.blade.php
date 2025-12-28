<select wire:model.live="selectedCategory" class="border-0 text-sm rounded-lg ring-1 ring-inset ring-gray-200 focus:ring-inset focus:ring-indigo-600">
    <option value="">Alle Kategorien</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
</select>