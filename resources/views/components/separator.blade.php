@props([
    'vertical' => false
])

<div
    role="separator"
    aria-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
    {{ $attributes->class([
        'bg-gray-400',
        'w-[1px] h-full' => $vertical,
        'h-[1px] w-full' => ! $vertical
    ]) }}
>

</div>