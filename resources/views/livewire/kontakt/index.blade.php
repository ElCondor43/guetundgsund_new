<div>

    <x-h1>Der direkte Draht zu Guet und Gsund</x-h1>
    <x-p class="text-center">Ihr direkter Draht zu Guet und Gsund by Sylvia Christ.</x-p>

    {{-- Kontakt --}}
    <x-section class="py-6">
        <div class="flex flex-col gap-x-10 md:flex-row justify-center my-10">
            <div class="mb-8 md:mb-0">
                <div class="flex items-start gap-x-6">
                    <x-heroicon-s-home class="w-6 text-green-700" />
                    <x-p>
                        Guet und Gsund by Sylvia Christ <br>
                        Oberrainstrasse 7 <br>
                        8735 Eschenbach SG <br>
                    </x-p>
                </div>
            </div>
            <div>
                <div class="flex items-center gap-x-6">
                    <x-heroicon-s-phone class="w-6 text-green-700" />
                    <x-p>079 707 21 81</x-p>
                </div>
                <div class="flex items-center gap-x-6">
                    <x-heroicon-s-envelope class="w-6 text-green-700" />
                    <x-p>sylvia@guetundgsund.com</x-p>
                </div>
            </div>
        </div>
    </x-section>

    {{-- Google Maps --}}
    <div class="w-full bg-light-gray mb-10">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2708.5054524301318!2d8.961979016109881!3d47.24581872082291!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479ac9f63d80358d%3A0xe8982ca19615416c!2sGuet%20und%20Gsund!5e0!3m2!1sde!2sch!4v1638719928017!5m2!1sde!2sch"
            width="100%" height="500px" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

    {{-- Anfrage --}}
    <div class="w-full md:w-1/2 mx-auto mb-10">
        <x-h2 class="text-center">Anfrage</x-h2>

        @if ($showForm)
            <form wire:submit="form" class="max-w-md mx-auto">
                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" wire:model="email" name="floating_email" id="floating_email"
                        class="block py-2.5 px-0 w-full text-lg text-gray-900 bg-transparent border-0 border-b border-green-700 appearance-none focus:outline-none focus:ring-0 focus:border-green-700 peer"
                        placeholder=" " />
                    <label for="floating_email"
                        class="peer-focus:font-medium absolute text-lg text-green-700 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-green-700 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email
                        Adresse</label>
                    <div class="mt-1 ml-1">
                        @error('email')
                            <span class="error text-red-600 italic">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" wire:model="name" name="floating_name" id="floating_name"
                        class="block py-2.5 px-0 w-full text-lg text-gray-900 bg-transparent border-0 border-b border-green-700 appearance-none focus:outline-none focus:ring-0 focus:border-green-700 peer"
                        placeholder=" " />
                    <label for="floating_name"
                        class="peer-focus:font-medium absolute text-lg text-green-700 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-green-700 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Name</label>
                    <div class="mt-1 ml-1">
                        @error('name')
                            <span class="error text-red-600 italic">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" wire:model="phone" name="floating_phone" id="floating_phone"
                        class="block py-2.5 px-0 w-full text-lg text-gray-900 bg-transparent border-0 border-b border-green-700 appearance-none focus:outline-none focus:ring-0 focus:border-green-700 peer"
                        placeholder=" " />
                    <label for="floating_phone"
                        class="peer-focus:font-medium absolute text-lg text-green-700 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-green-700 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Telefon</label>
                    <div class="mt-1 ml-1">
                        @error('phone')
                            <span class="error text-red-600 italic">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <textarea wire:model="message" name="floating_text" rows="4" id="floating_text"
                        class="block py-2.5 px-0 w-full text-lg text-gray-900 bg-transparent border-0 border-b border-green-700 appearance-none focus:outline-none focus:ring-0 focus:border-green-700 peer"
                        placeholder=" "></textarea>
                    <label for="floating_text"
                        class="peer-focus:font-medium absolute text-lg text-green-700 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-green-700 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Ihre
                        Nachricht</label>
                    <div class="mt-1 ml-1">
                        @error('message')
                            <span class="error text-red-600 italic">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <button type="submit"
                    class="text-white bg-green-700 hover:bg-green-800 transform duration-300 font-medium rounded w-full sm:w-auto px-5 py-2.5 text-center">Abschicken</button>
            </form>
        @else
            <div class=" text-center bg-green-100 p-8 mx-auto mb-20 mt-10">
                <x-p>Vielen Dank für Deine Anfrage, ich werde mich in Kürze bei Dir melden.</x-p>
            </div>
        @endif
    </div>

    {{-- Impressum --}}
    <div class="w-full bg-light-gray">
        <x-section class="py-6">
            <x-h2 class="text-center">Impressum</x-h2>
            <div class="flex flex-col gap-x-10 md:flex-row my-10 md:justify-center">
                <div class="mb-8 md:mb-0">
                    <div class="flex items-start gap-x-6">
                        <x-heroicon-s-home class="w-6 text-green-700" />
                        <x-p>
                            Guet und Gsund by Sylvia Christ <br>
                            Oberrainstrasse 7 <br>
                            8735 Eschenbach SG <br>
                        </x-p>
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-x-6">
                        <x-heroicon-s-phone class="w-6 text-green-700" />
                        <x-p>079 707 21 81</x-p>
                    </div>
                    <div class="flex items-center gap-x-6">
                        <x-heroicon-s-envelope class="w-6 text-green-700" />
                        <x-p>sylvia@guetundgsund.com</x-p>
                    </div>
                </div>
            </div>
            <x-p class="!text-base mb-4">Die Inhalte dieser Website werden mit grösstmöglicher Sorgfalt erstellt. Guet
                und
                Gsund
                by Sylvia Christ
                übernimmt jedoch keine Gewähr für die Richtigkeit, Vollständigkeit und Aktualität der bereitgestellten
                Inhalte und behält sich das Recht vor, Inhalte jederzeit und ohne Ankündigung zu ändern.</x-p>
            <x-p class=" !text-base">Sämtliche Behandlungen sind ergänzend und unterstützend zu anderen Therapien. Sie
                ersetzen keine schulmedizinische Betreuung. Es werden keine Diagnosen erstellt und Heilversprechen
                ausgesprochen.</x-p>
        </x-section>
    </div>
</div>
