@php
    $gambarList = $gambarList ?? [];
    if (empty($gambarList) && !empty($gambarUrl)) {
        $gambarList = [$gambarUrl];
    }
@endphp

<div class="mb-6">
    <div
        id="galeriProduk"
        class="aspect-square w-full overflow-hidden rounded-2xl border-2 border-brand/30 bg-gray-50">

        @if(!empty($ikon))
            <div class="flex h-full w-full items-center justify-center text-brand">
                <i class="fa-solid {{ $ikon }} text-8xl md:text-9xl"></i>
            </div>
        @elseif(count($gambarList) > 0)
            @foreach($gambarList as $index => $url)
                <img
                    src="{{ $url }}"
                    alt="{{ $alt ?? 'Gambar produk' }}"
                    class="galeri-slide w-full h-full object-cover {{ $index === 0 ? '' : 'hidden' }}"
                    data-index="{{ $index }}">
            @endforeach
        @else
            <img
                src="{{ asset('gambar/default-produk.jpg') }}"
                alt="{{ $alt ?? 'Gambar produk' }}"
                class="w-full h-full object-cover">
        @endif

    </div>

    @if(count($gambarList) > 1)
        <div class="flex justify-center gap-2 mt-4" id="galeriDots">
            @foreach($gambarList as $index => $url)
                <button
                    type="button"
                    class="galeri-dot w-2.5 h-2.5 rounded-full transition {{ $index === 0 ? 'bg-brand' : 'bg-gray-300' }}"
                    data-index="{{ $index }}"
                    aria-label="Gambar {{ $index + 1 }}"></button>
            @endforeach
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const slides = document.querySelectorAll('.galeri-slide');
                const dots = document.querySelectorAll('.galeri-dot');
                if (!slides.length || !dots.length) return;

                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        const index = parseInt(this.dataset.index, 10);

                        slides.forEach(function (slide, i) {
                            slide.classList.toggle('hidden', i !== index);
                        });

                        dots.forEach(function (d, i) {
                            d.classList.toggle('bg-brand', i === index);
                            d.classList.toggle('bg-gray-300', i !== index);
                        });
                    });
                });
            });
        </script>
    @endif
</div>
