<select {{ $attributes->merge(['class' => 'rounded-md border-gray-300 w-full']) }}>
    <option disabled value="">{{ $slot }}...</option>
    @foreach ($items as $item)
        <option value="{{ $item->id }}">{{ $item->name }}</option>
    @endforeach
</select>