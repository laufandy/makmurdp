@php
    $untukStaff = $untukStaff ?? false;
    $tampilkan = $untukStaff
        ? $pesanan->pembayarans->isNotEmpty()
        : $pesanan->tampilkanRiwayatPembayaranPelanggan();
@endphp
@if($tampilkan)
    @php
        $tampilkanSisaDp = $pesanan->status_pembayaran === 'DP' && $pesanan->sisaPembayaran() > 0;
        $dibayarKumulatif = 0;
        $colspanFooter = 1 + ($untukStaff ? 1 : 0) + ($tampilkanSisaDp ? 1 : 0);
    @endphp
    <div class="mt-6 bg-white border rounded-2xl p-6">
        <h2 class="font-bold text-lg mb-4">Riwayat Pembayaran</h2>

        @if($pesanan->pembayarans->count())
            <div class="overflow-x-auto">
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2 text-left">Tanggal & Waktu</th>
                            <th class="border p-2 text-right">Jumlah</th>
                            <th class="border p-2 text-left">Metode</th>
                            @if($untukStaff)
                                <th class="border p-2 text-left">Dicatat Oleh</th>
                            @endif
                            @if($tampilkanSisaDp)
                                <th class="border p-2 text-right">Sisa Kekurangan</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->pembayarans as $bayar)
                            @php
                                $dibayarKumulatif += $bayar->jumlah;
                                $sisaSetelahBayar = max(0, $pesanan->total_harga - $dibayarKumulatif);
                            @endphp
                            <tr>
                                <td class="border p-2 whitespace-nowrap">{{ $bayar->created_at->format('d/m/Y H:i') }}</td>
                                <td class="border p-2 text-right font-medium">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</td>
                                <td class="border p-2">{{ $bayar->metode ?? '-' }}</td>
                                @if($untukStaff)
                                    <td class="border p-2">{{ $bayar->user?->name ?? '-' }}</td>
                                @endif
                                @if($tampilkanSisaDp)
                                    <td class="border p-2 text-right font-medium {{ $sisaSetelahBayar > 0 ? 'text-red-600' : 'text-emerald-700' }}">
                                        Rp {{ number_format($sisaSetelahBayar, 0, ',', '.') }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="border p-2">Total Dibayar</td>
                            <td class="border p-2 text-right">Rp {{ number_format($pesanan->totalDibayar(), 0, ',', '.') }}</td>
                            <td class="border p-2" colspan="{{ $colspanFooter }}"></td>
                        </tr>
                        @if($tampilkanSisaDp)
                            <tr>
                                <td class="border p-2">Sisa Kekurangan</td>
                                <td class="border p-2 text-right text-red-600" colspan="{{ 2 + ($untukStaff ? 1 : 0) + ($tampilkanSisaDp ? 1 : 0) }}">
                                    Rp {{ number_format($pesanan->sisaPembayaran(), 0, ',', '.') }}
                                    <span class="block text-xs font-normal text-gray-500 mt-0.5">
                                        dari total order Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
        @elseif(! $untukStaff)
            <p class="text-gray-600 text-sm">Belum ada pembayaran tercatat.</p>
            @if($tampilkanSisaDp)
                <p class="text-red-600 font-semibold mt-3">
                    Sisa kekurangan: Rp {{ number_format($pesanan->sisaPembayaran(), 0, ',', '.') }}
                    <span class="block text-xs font-normal text-gray-500 mt-0.5">
                        dari total order Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </span>
                </p>
            @endif
        @endif
    </div>
@endif
