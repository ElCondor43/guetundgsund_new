@props([
    'color' => 'purple',
    'route' => ''
])

<button {{ $attributes->merge(['class' => 'flex gap-x-2 bg-'.$color.'-200 rounded-lg items-center py-2 px-4 border border-'.$color.'-700 hover:bg-'.$color.'-300 hover:duration-300']) }}>
    <x-heroicon-o-check class="w-6 text-{{ $color }}-700"/>
    <span class="text-{{ $color }}-700">{{ $slot }}</span>
</button>     