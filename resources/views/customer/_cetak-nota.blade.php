@if(
    session('customer_id')
    && $pesanan->customer_id === (int) session('customer_id')
    && $pesanan->bolehCetakNotaPelanggan()
)
    <a
        href="{{ route('pesanan.cetak-nota', $pesanan->kode_unik) }}"
        target="_blank"
        class="inline-flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900 transition">
        <i class="fa-solid fa-print"></i> Cetak Nota
    </a>
@endif
