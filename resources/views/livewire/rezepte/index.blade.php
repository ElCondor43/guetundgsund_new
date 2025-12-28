<div>
    <x-h1>Rezepte mit Video</x-h1>
    <x-section class="mb-8">
        <x-p class="mb-8">Hier sind einige Rezepte mit Video, welche einfach nachgemacht werden können. Für alle Rezepte
            gilt: Guet und Gsund</x-p>
        <div id="videoContainer" class="flex flex-wrap justify-evenly gap-8">
            <!--Inhalt in script unterhalb-->
        </div>
    </x-section>
</div>

@push('scripts')
    <script>
        fetch(
                "https://youtube.googleapis.com/youtube/v3/search?part=snippet&channelId=UCwyqtHvKkRr8gg1s89zQ8vg&eventType=none&maxResults=100&order=date&type=video&key=AIzaSyDzIw_Cgfl0F-L7wLAsPlPNFL3UoOEXJy0"
            )
            .then((result) => {
                return result.json()
            }).then((data) => {
                console.log(data)
                let videos = data.items
                let videoContainer = document.querySelector("#videoContainer")
                for (video of videos) {
                    videoContainer.innerHTML += `


        <div class="w-80 bg-white border border-gray-200 rounded-lg shadow">
                <a href="https://www.youtube.com/watch?v=${video.id.videoId}" target="_blank">
                    <div class="relative">
                        <img class="rounded-t-lg" src="${video.snippet.thumbnails.medium.url}" alt="${video.snippet.title}" />
                        <span class=" absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <x-heroicon-o-play-circle
                                class="w-12 text-green-700 hover:text-green-900 bg-gray-100 rounded opacity-60" />
                        </span>
                    </div>
                </a>
                <div class="p-5">
                    <x-h3 class="mb-2">
                        ${video.snippet.title}
                    </x-h3>
                    <x-p class="!text-lg mb-4">
                        ${video.snippet.description}
                    </x-p>
                    <a href="pdf/${video.id.videoId}.pdf" target="blank" 
                        class="inline-flex gap-x-2 items-center px-3 py-2 text-sm font-medium text-center text-white bg-green-700 rounded hover:bg-green-800 transition duration-300">
                        Rezept
                        <x-heroicon-o-document-arrow-down class="w-6" />
                    </a>
                </div>
            </div>
    `
                }
            })
    </script>
@endpush
