<div class=" bg-[#1A1A1A]">
    <div class="heading text-center" data-aos="zoom-in-up">
        <h3 class="font-elsie-s text-[#eec373] text-[30px]">Gallery</h3>
    </div>
    <div class="gallery" data-aos="zoom-in-up">
        @php
            $defaultGallery = [
                asset('image/foto/WhatsApp Image 2025-05-20 at 10.28.10 (1).jpeg'),
                asset('image/foto/WhatsApp Image 2025-05-20 at 10.28.11 (1).jpeg'),
                asset('image/foto/WhatsApp Image 2025-05-20 at 10.28.12 (1).jpeg'),
                asset('image/foto/WhatsApp Image 2025-05-20 at 10.28.12 (3).jpeg'),
            ];

            $galleryImages = [];
            if (method_exists($invitation, 'getMedia')) {
                $galleryMedia = $invitation->getMedia('foto_gallery');
                if ($galleryMedia->isNotEmpty()) {
                    $galleryImages = $galleryMedia->map(fn ($media) => $media->getUrl())->toArray();
                }
            }

            if (empty($galleryImages)) {
                $galleryImages = $defaultGallery;
            }
        @endphp

        @foreach ($galleryImages as $index => $image)
            <img src="{{ $image }}"
                class="max-h-72 w-full object-cover px-8 py-4 " alt="Gallery {{ $index + 1 }}"
                data-aos="{{ $index % 2 === 0 ? 'fade-left' : 'fade-right' }}">
        @endforeach
    </div>
    <div class="card bg-[#252525] p-8 mx-8 rounded-2xl mt-4 relative z-40" data-aos="zoom-in-up">
        <p class="text-[#F4DFBA] font-elsie text-[18px] text-center leading-[20px]" data-aos="zoom-in">"Dan di antara
            ayat-ayat-Nya ialah
            Dia menciptakan
            untukmu
            istri-istri dari jenismu sendiri, supaya kamu merasa nyaman kepadanya, dan dijadikan-Nya di antaramu
            mawadah dan rahmah. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang
            berpikir"
            - AR-RUM 21 -</p>
    </div>
    <div class="gunungankembar relative w-fit h-fit -mb-24" data-aos="zoom-out">
        <img src="{{ asset('image/gunungankembar.png') }}" class="w-full relative -top-28 left-0.5 -translate-x-0.5"
            alt="">
    </div>
</div>