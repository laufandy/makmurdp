@extends('head-produksi.layout')

@section('isi-dashboard')

@php
    $modePelunasan = $pesanan->perluPelunasan();
    $bayarSaatAmbil = $pesanan->status_pembayaran === 'Bayar Saat Ambil' && ! $modePelunasan;
    $siapLunasBerhasil = $pesanan->siapDilunasi();
    $siapDiambil = $pesanan->siapDiambil();
    $tampilkanAksiProduksi = $pesanan->status === \App\Models\Pesanan::STATUS_REVIEW_KASIR;
@endphp

<div class="bg-white rounded-xl p-6">
  @if($modePelunasan)
    <a href="{{ route('order.kasir.pelunasan') }}" class="text-sm text-brand hover:underline">&larr; Kembali ke Pelunasan</a>
    <h1 class="text-2xl font-bold mb-2 mt-2">Pelunasan Order</h1>
  @else
    <h1 class="text-2xl font-bold mb-2">Verifikasi Pembayaran</h1>
  @endif
    <p class="font-mono text-brand mb-6">{{ $pesanan->kode_unik }}</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    @include('order._detail-info', ['pesanan' => $pesanan, 'showProduksi' => false])

    @if($modePelunasan)
        <div class="grid md:grid-cols-3 gap-4 mb-6 text-sm">
            <div class="border rounded-xl p-4 bg-gray-50">
                <p class="text-gray-600">Total Order</p>
                <p class="text-xl font-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
            </div>
            <div class="border rounded-xl p-4 bg-gray-50">
                <p class="text-gray-600">Total Dibayar</p>
                <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($pesanan->totalDibayar(), 0, ',', '.') }}</p>
            </div>
            <div class="border rounded-xl p-4 bg-gray-50">
                <p class="text-gray-600">Sisa</p>
                <p class="text-xl font-bold {{ $pesanan->sisaPembayaran() > 0 ? 'text-red-600' : 'text-emerald-700' }}">
                    Rp {{ number_format($pesanan->sisaPembayaran(), 0, ',', '.') }}
                </p>
            </div>
        </div>
    @endif

    @if($pesanan->bukti_transfer_path && ! $modePelunasan)
        <div class="mb-6">
            <p class="font-semibold mb-2">Bukti Transfer:</p>
            <a href="{{ asset('storage/'.$pesanan->bukti_transfer_path) }}" target="_blank">
                <img src="{{ asset('storage/'.$pesanan->bukti_transfer_path) }}" class="max-w-xs border rounded-lg">
            </a>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <form action="{{ route('order.kasir.pembayaran', $pesanan->id) }}" method="POST" class="border rounded-xl p-4 space-y-3" id="formPembayaran">
            @csrf
            <input type="hidden" name="status_pembayaran_cek" id="statusPembayaranCek" value="{{ $pesanan->status_pembayaran }}">
            <h3 class="font-bold">{{ $modePelunasan ? 'Catat Pembayaran Pelunasan' : 'Catat Pembayaran' }}</h3>
            @unless($modePelunasan)
            <p id="hintBayarSaatAmbil" class="text-sm text-gray-600 {{ $bayarSaatAmbil ? '' : 'hidden' }}">
                Status <strong>Bayar Saat Ambil</strong> — jumlah pembayaran tidak wajib diisi.
            </p>
            @endunless
            @if($modePelunasan)
            <div class="flex gap-2">
                <input
                    type="text"
                    id="inputJumlahDisplay"
                    inputmode="numeric"
                    placeholder="Jumlah (Rp)"
                    autocomplete="off"
                    required
                    class="flex-1 w-full border rounded p-2">
                <button
                    type="button"
                    id="btnIsiLunas"
                    class="shrink-0 px-3 py-2 rounded-lg text-sm font-semibold border border-emerald-600 text-emerald-700 hover:bg-emerald-50 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
                    @disabled($pesanan->sisaPembayaran() <= 0)>
                    Isi Lunas
                </button>
            </div>
            @else
            <input
                type="text"
                id="inputJumlahDisplay"
                inputmode="numeric"
                placeholder="Jumlah (Rp)"
                autocomplete="off"
                @if(! $bayarSaatAmbil) required @endif
                class="w-full border rounded p-2">
            @endif
            <input type="hidden" name="jumlah" id="inputJumlah">
            <select
                name="metode"
                id="selectMetode"
                class="w-full border rounded p-2"
                @if($modePelunasan) required @elseif(! $bayarSaatAmbil) required @endif>
                <option value="">— Pilih metode —</option>
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
                <option value="Transfer Bank">Transfer Bank</option>
            </select>
            <textarea name="keterangan" placeholder="Keterangan" rows="2" class="w-full border rounded p-2"></textarea>
            <div class="flex flex-wrap gap-3">
                <button type="submit" name="action" value="save" class="bg-brand text-white px-4 py-2 rounded-lg">
                    Simpan
                </button>
                @if($tampilkanAksiProduksi)
                <button
                    type="submit"
                    name="action"
                    value="save_produksi"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
                    onclick="return confirm('Teruskan ke produksi?')">
                    Simpan dan Produksi
                </button>
                @endif
            </div>
        </form>

        <form action="{{ route('order.kasir.status-pembayaran', $pesanan->id) }}" method="POST" class="border rounded-xl p-4 space-y-3" id="formStatusPembayaran">
            @csrf
            <h3 class="font-bold">Status Pembayaran</h3>
            <select name="status_pembayaran" id="statusPembayaran" class="w-full border rounded p-2">
                @foreach(config('produksi.status_pembayaran') as $status)
                    <option value="{{ $status }}" {{ $pesanan->status_pembayaran === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            <div class="flex flex-wrap gap-3">
                <button type="submit" name="action" value="update" class="bg-amber-500 text-white px-4 py-2 rounded-lg">
                    Update Status
                </button>
                @if($tampilkanAksiProduksi)
                <button
                    type="submit"
                    name="action"
                    value="update_produksi"
                    id="btnUpdateProduksi"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 {{ $bayarSaatAmbil ? '' : 'hidden' }}"
                    onclick="return confirm('Update status dan teruskan ke produksi?')">
                    Update dan Produksi
                </button>
                @endif
            </div>
        </form>
    </div>

    @if($pesanan->pembayarans->count())
        @php
            $tampilkanSisaDp = $pesanan->status_pembayaran === 'DP' && $pesanan->sisaPembayaran() > 0;
            $dibayarKumulatif = 0;
        @endphp
        <h3 class="font-bold mb-3">Riwayat Pembayaran</h3>
        <div class="overflow-x-auto mb-6">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">Tanggal & Waktu</th>
                        <th class="border p-2 text-right">Jumlah</th>
                        <th class="border p-2 text-left">Metode</th>
                        <th class="border p-2 text-left">Dicatat Oleh</th>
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
                            <td class="border p-2">{{ $bayar->user?->name ?? '-' }}</td>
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
                        <td class="border p-2" colspan="2"></td>
                        @if($tampilkanSisaDp)
                            <td class="border p-2"></td>
                        @endif
                    </tr>
                    @if($tampilkanSisaDp)
                        <tr>
                            <td class="border p-2">Sisa Kekurangan</td>
                            <td class="border p-2 text-right text-red-600" colspan="4">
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
    @endif

    @if($modePelunasan)
        <form action="{{ route('order.kasir.selesai-pelunasan', $pesanan->id) }}" method="POST"
            onsubmit="return confirm('Konfirmasi pelunasan lunas dan teruskan ke antrian pengambilan?')">
            @csrf
            <input type="hidden" name="status_pembayaran" value="Lunas">
            <button
                type="submit"
                class="px-6 py-3 rounded-xl font-semibold transition {{ $siapLunasBerhasil ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-gray-200 text-gray-500 cursor-not-allowed' }}"
                @disabled(! $siapLunasBerhasil)>
                Lunas Berhasil → Siap Diambil
            </button>
            @unless($siapLunasBerhasil)
                <p class="text-sm text-amber-700 mt-2">
                    Set status <strong>Lunas</strong> dan pastikan total pembayaran ≥ Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}.
                </p>
            @endunless
        </form>
    @elseif($tampilkanAksiProduksi)
        <form action="{{ route('order.kasir.produksi', $pesanan->id) }}" method="POST" onsubmit="return confirm('Teruskan ke produksi?')">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700">
                Teruskan ke Produksi
            </button>
        </form>
    @elseif($siapDiambil)
        <form action="{{ route('order.kasir.diambil', $pesanan->id) }}" method="POST" class="mb-6 border border-green-300 bg-green-50 rounded-xl p-4"
            onsubmit="return confirm('Tandai order ini sudah diambil pelanggan? Waktu pengambilan akan dicatat.')">
            @csrf
            <h3 class="font-bold text-green-800 mb-2">Pengambilan Order</h3>
            <p class="text-sm text-green-900 mb-3">Order siap diambil (pembayaran lunas). Klik tombol di bawah saat pelanggan sudah mengambil pesanan.</p>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Tandai Order Sudah Diambil</button>
        </form>
    @endif

    @if($pesanan->status === \App\Models\Pesanan::STATUS_ORDER_DIAMBIL && $pesanan->diambil_at)
        <div class="mb-6 border rounded-xl p-4 bg-gray-50 text-sm">
            <p><b>Diambil pada:</b> {{ $pesanan->diambil_at->format('d M Y H:i') }}</p>
            @if($pesanan->diambilOleh)
                <p><b>Ditandai oleh:</b> {{ $pesanan->diambilOleh->name }}</p>
            @endif
        </div>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const displayJumlah = document.getElementById('inputJumlahDisplay');
    const hiddenJumlah = document.getElementById('inputJumlah');
    const formPembayaran = document.getElementById('formPembayaran');

    function parseRupiah(value) {
        return parseInt(String(value).replace(/\D/g, ''), 10) || 0;
    }

    function formatRupiah(value) {
        const num = parseRupiah(value);
        if (!num) return '';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncJumlahHidden() {
        if (!hiddenJumlah || !displayJumlah) return;
        const raw = parseRupiah(displayJumlah.value);
        hiddenJumlah.value = raw > 0 ? raw : '';
    }

    displayJumlah?.addEventListener('input', function () {
        const cursorFromEnd = this.value.length - this.selectionStart;
        this.value = formatRupiah(this.value);
        const newPos = Math.max(0, this.value.length - cursorFromEnd);
        this.setSelectionRange(newPos, newPos);
        syncJumlahHidden();
    });

    formPembayaran?.addEventListener('submit', function () {
        syncJumlahHidden();
    });

    @if($modePelunasan)
    const sisaPelunasan = {{ (int) $pesanan->sisaPembayaran() }};
    document.getElementById('btnIsiLunas')?.addEventListener('click', function () {
        if (!displayJumlah || sisaPelunasan <= 0) return;
        displayJumlah.value = formatRupiah(sisaPelunasan);
        syncJumlahHidden();
        displayJumlah.focus();
    });
    @endif

    @unless($modePelunasan)
    const statusSelect = document.getElementById('statusPembayaran');
    const hint = document.getElementById('hintBayarSaatAmbil');
    const btnUpdateProduksi = document.getElementById('btnUpdateProduksi');
    const selectMetode = document.getElementById('selectMetode');

    if (!statusSelect || !displayJumlah) return;

    function syncBayarSaatAmbil() {
        const bayarSaatAmbil = statusSelect.value === 'Bayar Saat Ambil';
        displayJumlah.required = !bayarSaatAmbil;
        selectMetode.required = !bayarSaatAmbil;
        hint?.classList.toggle('hidden', !bayarSaatAmbil);
        if (btnUpdateProduksi) {
            btnUpdateProduksi.classList.toggle('hidden', !bayarSaatAmbil);
        }
        document.getElementById('statusPembayaranCek').value = statusSelect.value;
    }

    formPembayaran?.addEventListener('submit', function () {
        document.getElementById('statusPembayaranCek').value = statusSelect.value;
        syncJumlahHidden();
    });

    statusSelect.addEventListener('change', syncBayarSaatAmbil);
    syncBayarSaatAmbil();
    @endunless
});
</script>

@endsection
