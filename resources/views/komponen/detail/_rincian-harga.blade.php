<div class="border-2 border-brand/30 rounded-2xl p-4 mb-4">

    <h2 class="font-bold mb-3">
        RINCIAN HARGA PRODUK
    </h2>

    @if(($tipe ?? 'paket') === 'custom')
        <p class="text-gray-700">
            Harga menyesuaikan spesifikasi bahan, ukuran, dan finishing yang Anda pilih.
            Total akan dihitung otomatis saat mengisi form pesan.
        </p>
    @else
        <p class="text-2xl font-bold text-brand mb-3">
            Rp {{ number_format($produk->harga_dasar, 0, ',', '.') }}
        </p>

        @if($produk->hargas->isNotEmpty())
            <div class="text-sm">
                <p class="font-semibold text-gray-700 mb-2">Harga tier:</p>
                <ul class="space-y-1 text-gray-600">
                    @foreach($produk->hargas->sortBy('minimal_qty') as $harga)
                        <li class="flex justify-between gap-4">
                            <span>
                                @if($harga->nama_varian)
                                    {{ $harga->nama_varian }}
                                @else
                                    Min. {{ $harga->minimal_qty }} qty
                                @endif
                            </span>
                            <span class="font-medium">
                                Rp {{ number_format($harga->harga, 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($produk->jenis_perhitungan)
            <p class="text-sm text-gray-500 mt-3">
                Perhitungan: {{ ucfirst($produk->jenis_perhitungan) }}
            </p>
        @endif
    @endif

</div>
