@props(['name'])

@error($name)
    <div class="text-red-600 text-sm font-semibold m-1">
        {{ $message }}
    </div>
@enderror