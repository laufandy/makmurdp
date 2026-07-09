@php
    $ulasan = [
        [
            'nama' => 'Budi Santoso',
            'rating' => 5,
            'tanggal' => '12 Mei 2026',
            'teks' => 'Hasil cetaknya tajam dan warnanya akurat. Pengerjaan cepat, recommended!',
        ],
        [
            'nama' => 'Siti Rahmawati',
            'rating' => 5,
            'tanggal' => '3 Mei 2026',
            'teks' => 'Pesan banner untuk acara kantor, kualitas bagus dan tepat waktu. Puas banget.',
        ],
        [
            'nama' => 'Andi Prasetyo',
            'rating' => 4,
            'tanggal' => '28 Apr 2026',
            'teks' => 'Harga bersaing, komunikasi admin responsif. Akan order lagi untuk kebutuhan bisnis.',
        ],
    ];
@endphp

<div class="border-2 border-brand/30 rounded-2xl p-4 mt-6">

    <h2 class="text-lg font-bold mb-4 text-center">
        ULASAN PRODUK
    </h2>

    <div class="space-y-4">
        @foreach($ulasan as $item)
            <div class="border border-gray-100 rounded-xl p-3 bg-gray-50/50">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <p class="font-semibold text-sm">{{ $item['nama'] }}</p>
                    <p class="text-xs text-gray-500">{{ $item['tanggal'] }}</p>
                </div>

                <div class="flex gap-0.5 mb-2 text-xs">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= $item['rating'] ? 'text-amber-400' : 'text-gray-300' }}"></i>
                    @endfor
                </div>

                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ $item['teks'] }}
                </p>
            </div>
        @endforeach
    </div>

</div>
