<div>
    <x-carousel />

    @if (session('message'))
        <div class="max-w-2xl mx-auto my-10 bg-green-100 text-4xl text-center text-green-700 border border-green-300">
            {{ session('message') }}
        </div>
    @endif

    <div
        class="max-w-6xl mt-10 mx-auto px-8 bg-blue-50 p-10 rounded-3xl text-5xl text-gray-500 font-light text-center leading-snug">
        <div>Willst Du mit dem Essen Deine Sinne befriedigen oder Deinen Körper nähren?</div>
        <div class="bg-blue-300 h-0.5 w-1/2 mx-auto rounded my-10"></div>
        <div>Werde Dir bewusst: <br>Der Körper ist der Tempel Deiner Seele und Dein Essen liefert die Bausteine dazu.
        </div>
        <div class=" text-lg text-end mt-10">Zitat: Autor unbekannt</div>
    </div>

    <x-h1>Schritt für Schritt gemeinsam</x-h1>

    <x-section class="mb-8">

        <x-p>Es fängt mit einem Gespräch an, damit wir gemeinsam einen Weg erarbeiten können. Je nach Wunsch und Situation
            könnte ein möglicher Weg so aussehen:</x-p>
        <div class="flex flex-col gap-x-6 md:flex-row items-center justify-center mt-10">
            <div class="w-full md:w-1/2 mb-8 md:mb-0">
                <img class="mx-auto" src="/img/smiley-haende.jpg" alt="Smiley mit Händen">
            </div>
            <div class="w-full md:w-1/2 text-center md:text-start">
                <x-h2>Wir unterhalten uns</x-h2>
            </div>
        </div>
        <div class="flex flex-col gap-x-6 md:flex-row items-center justify-center mt-10">
            <div class="w-full md:w-1/2 mb-8 md:mb-0">
                <img class="mx-auto" src="/img/smiley-shopping.png" alt="Smiley mit Einkaufswagen">
            </div>
            <div class="w-full md:w-1/2 text-center md:text-start">
                <x-h2>Wir gehen shoppen</x-h2>
            </div>
        </div>
        <div class="flex flex-col gap-x-6 md:flex-row items-center justify-center mt-10">
            <div class="w-full md:w-1/2 mb-8 md:mb-0">
                <img class="mx-auto" src="/img/smiley-koch.gif" alt="Smiley als Koch">
            </div>
            <div class="w-full md:w-1/2 text-center md:text-start">
                <x-h2>Wir kochen zusammen</x-h2>
            </div>
        </div>

    </x-section>
</div>
