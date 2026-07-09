@php
    $items = $keranjangItems ?? [];
    $total = collect($items)->sum('harga');
@endphp

<div class="border-2 border-brand/30 rounded-2xl p-4 mb-6">

    <h2 class="font-bold mb-3">
        RINCIAN ORDER
    </h2>

    @if(count($items) === 0)
        <p class="text-gray-500 text-sm">
            Keranjang masih kosong.
        </p>
    @else
        <ul class="space-y-3">
            @foreach($items as $item)
                <li class="text-sm border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold truncate">{{ $item['nama'] }}</p>
                            <span class="inline-block text-xs px-2 py-0.5 rounded-full mt-1 {{ ($item['tipe'] ?? '') === 'custom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ($item['tipe'] ?? '') === 'custom' ? 'Custom' : 'Paket' }}
                            </span>
                            <p class="text-gray-600 mt-1">Qty: {{ $item['qty'] ?? 1 }}</p>
                        </div>
                        <p class="font-medium whitespace-nowrap">
                            Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-200">
            <span class="font-semibold">Total</span>
            <span class="font-bold text-brand">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>
    @endif

</div>
