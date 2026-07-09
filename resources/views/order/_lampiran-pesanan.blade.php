<div class="bg-white border rounded-2xl p-6 mb-6">
    <h2 class="font-bold text-lg mb-4">Lampiran File Customer</h2>
    <p class="text-sm text-gray-600 mb-4">
        Periksa file desain dari customer sebelum approve order.
    </p>

    @foreach($pesanan->detailPesanans as $item)
        <div class="border-t pt-4 mt-4 first:border-t-0 first:pt-0 first:mt-0">
            <p class="font-semibold mb-3">{{ $item->namaTampilan() }}</p>

            @if($item->relationLoaded('lampirans') && $item->lampirans->count())
                <div class="flex flex-wrap gap-4">
                    @foreach($item->lampirans as $lampiran)
                        @include('komponen._thumbnail-lampiran', [
                            'lampiran' => $lampiran,
                            'sizeClass' => 'w-32 h-32',
                            'showFilename' => true,
                        ])
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Tidak ada lampiran untuk item ini.</p>
            @endif
        </div>
    @endforeach
</div>
