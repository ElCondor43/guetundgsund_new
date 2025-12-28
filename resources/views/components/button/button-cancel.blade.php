<div class="flex gap-x-2 bg-red-200 rounded-lg items-center py-2 px-4 border-red-500 border hover:bg-red-300 hover:duration-300">
    <x-heroicon-o-x-circle class="w-6 text-red-700"/>
    <a href="{{ route($route, $parameter ?? '') }}" class="text-red-700">{{ $text }}</a>
</div>