<form action="{{ route('order.head.maintenance-set', $pesanan->id) }}" method="POST" class="border border-red-200 rounded-xl p-4 space-y-4">
    @csrf
    <h3 class="font-semibold text-red-700">Maintenance per Item</h3>
    <p class="text-sm text-gray-600">
        Pilih item yang perlu diperbaiki. Item yang tidak dipilih tetap dapat diproduksi oleh divisi masing-masing.
    </p>

    <div class="space-y-2">
        @foreach($pesanan->detailPesanans as $item)
            <label class="flex items-start gap-3 border rounded-lg p-3 {{ $item->dalamMaintenance() ? 'bg-red-50 opacity-75' : 'hover:bg-gray-50' }}">
                @if($item->dalamMaintenance())
                    <input type="checkbox" disabled checked class="mt-1">
                    <span class="text-sm">
                        <span class="font-semibold">{{ $item->namaTampilan() }}</span>
                        <span class="text-gray-500">— {{ $item->divisi_tugas ?? '-' }} · {{ $item->status_produksi }}</span>
                        <span class="block text-red-600 text-xs mt-1">Sedang maintenance</span>
                    </span>
                @else
                    <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" class="mt-1 item-maintenance-check">
                    <span class="text-sm">
                        <span class="font-semibold">{{ $item->namaTampilan() }}</span>
                        <span class="text-gray-500">— {{ $item->divisi_tugas ?? '-' }} · {{ $item->status_produksi }}</span>
                    </span>
                @endif
            </label>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-2 items-center">
        <input type="datetime-local" name="estimasi_selesai" required
            value="{{ $pesanan->estimasi_selesai?->format('Y-m-d\TH:i') }}"
            class="border rounded-lg p-2 text-sm">
        <input type="text" name="keterangan" placeholder="Keterangan maintenance" class="border rounded-lg p-2 text-sm flex-1 min-w-[200px]">
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm"
            onclick="return confirm('Item terpilih akan di-maintenance. Item lain tetap produksi. Lanjutkan?')">
            Aktifkan Maintenance
        </button>
    </div>
</form>
