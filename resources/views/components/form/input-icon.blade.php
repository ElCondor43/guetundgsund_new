<div class="flex border border-slate-300 rounded items-center overflow-hidden">
    <div class="bg-slate-100 h-10 w-10 border-e border-slate-300 flex justify-center items-center">
        {{ $slot }}
    </div>
    <div>
        <input {{ $attributes->merge() }} type="text" class="w-full border-none p-0 ps-2 focus:ring-0">
    </div>
</div>