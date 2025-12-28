<div class="flex gap-x-2 bg-green-200 rounded-lg items-center py-2 px-4 border-green-500 border hover:bg-green-300 hover:duration-300">
    <x-heroicon-o-pencil-square class="w-6 text-green-700"/>
    <a href="{{ route($route, $parameter ?? '') }}" class="text-green-700">{{ $slot }}</a>
</div>