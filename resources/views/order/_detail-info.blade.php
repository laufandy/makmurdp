<div class="bg-white border rounded-2xl p-6 mb-6">
    <div class="grid md:grid-cols-2 gap-4 text-sm">
        <p><b>Customer:</b> {{ $pesanan->nama_customer }}</p>
        <p><b>WhatsApp:</b> {{ $pesanan->nomor_hp }}</p>
        @if($pesanan->dibuat_oleh && $pesanan->relationLoaded('dibuatOleh') && $pesanan->dibuatOleh)
            <p><b>Dibuat oleh:</b> {{ $pesanan->dibuatOleh->name }} (Admin walk-in)</p>
        @elseif($pesanan->dibuat_oleh)
            <p><b>Dibuat oleh:</b> Admin walk-in</p>
        @endif
        <p class="flex flex-wrap items-center gap-2">
            <b>Status:</b>
            @include('order._status-badge', ['pesanan' => $pesanan])
        </p>
        <p><b>Status Pembayaran:</b> {{ $pesanan->status_pembayaran ?? '-' }}</p>
        @if($pesanan->estimasi_selesai && ! $pesanan->punyaItemMaintenance())
            <p><b>Perkiraan Selesai:</b> {{ $pesanan->estimasi_selesai->format('d M Y H:i') }}</p>
        @endif
        @if($pesanan->jenis_pembayaran)
            <p><b>Jenis Pembayaran:</b> {{ $pesanan->jenis_pembayaran }}</p>
        @endif
        @if($pesanan->punyaItemMaintenance())
            <p class="md:col-span-2">
                <span class="inline-flex flex-wrap items-center gap-x-3 gap-y-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-100 text-red-800 ring-1 ring-red-200">
                    <span><i class="fa-solid fa-wrench"></i> Ada item dalam maintenance</span>
                    @if($pesanan->estimasi_selesai)
                        <span class="font-normal">· Estimasi selesai: {{ $pesanan->estimasi_selesai->format('d M Y H:i') }}</span>
                    @endif
                </span>
            </p>
        @endif
    </div>
</div>

<div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0 mb-6">
<table class="w-full min-w-[600px] border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="border p-2 text-left">Item</th>
            <th class="border p-2">Qty</th>
            <th class="border p-2">Ukuran</th>
            <th class="border p-2 text-right">Harga</th>
            @if($showProduksi ?? false)
                <th class="border p-2">Divisi</th>
                <th class="border p-2">Status Produksi</th>
            @elseif($showStatusProduksi ?? false)
                <th class="border p-2">Status Produksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($pesanan->detailPesanans as $item)
            <tr class="{{ $item->dalamMaintenance() ? 'bg-red-50' : '' }}">
                <td class="border p-2 {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">
                    {{ $item->namaTampilan() }}
                    @if($item->dalamMaintenance())
                        <div class="text-xs text-red-700 font-medium mt-1">
                            <i class="fa-solid fa-wrench mr-1"></i> Sedang maintenance
                        </div>
                        @if($pesanan->estimasi_selesai)
                            <div class="text-xs text-red-700 mt-0.5">
                                Estimasi selesai: {{ $pesanan->estimasi_selesai->format('d M Y H:i') }}
                            </div>
                        @endif
                        @if($item->keterangan_maintenance)
                            <div class="text-xs text-red-600 mt-0.5">{{ $item->keterangan_maintenance }}</div>
                        @endif
                    @endif
                    @if($item->bahan_id && $item->finishing_labels)
                        <div class="text-xs text-gray-500 mt-1">
                            Finishing: {{ implode(', ', $item->finishing_labels) }}
                        </div>
                    @endif
                    @if($item->keterangan)
                        <div class="text-xs text-gray-500">{{ $item->keterangan }}</div>
                    @endif
                    @if($item->relationLoaded('lampirans') && $item->lampirans->count())
                        <div class="flex gap-1 mt-2">
                            @foreach($item->lampirans as $lampiran)
                                @include('komponen._thumbnail-lampiran', [
                                    'lampiran' => $lampiran,
                                    'sizeClass' => 'w-12 h-12',
                                ])
                            @endforeach
                        </div>
                    @endif
                </td>
                <td class="border p-2 text-center {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">{{ $item->qty }}</td>
                <td class="border p-2 text-center {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">{{ $item->ukuran ?? '-' }}</td>
                <td class="border p-2 text-right {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                @if($showProduksi ?? false)
                    <td class="border p-2 text-center {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">{{ $item->divisi_tugas ?? '-' }}</td>
                    <td class="border p-2 text-center {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">
                        @include('order._status-produksi-badge', [
                            'status' => $item->status_produksi,
                            'maintenance' => $item->dalamMaintenance(),
                        ])
                    </td>
                @elseif($showStatusProduksi ?? false)
                    <td class="border p-2 text-center {{ $item->dalamMaintenance() ? 'border-red-200' : '' }}">
                        @include('order._status-produksi-badge', [
                            'status' => $item->status_produksi,
                            'maintenance' => $item->dalamMaintenance(),
                        ])
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            @php
                $extraCols = ($showProduksi ?? false) ? 2 : (($showStatusProduksi ?? false) ? 1 : 0);
            @endphp
            <td colspan="{{ 3 + $extraCols }}" class="border p-2 text-right font-bold">Total</td>
            <td class="border p-2 text-right font-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
</div>
