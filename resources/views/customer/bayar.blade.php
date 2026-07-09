@extends('tata-letak.utama')

@section('konten')

<div class="max-w-2xl mx-auto py-10 px-4">

    <h1 class="text-2xl font-bold mb-2">Pembayaran</h1>
    <p class="font-mono text-brand mb-6">{{ $pesanan->kode_unik }}</p>

    <p class="mb-4">Total: <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></p>

    @if($rekenings->count())
        <div class="bg-brand-light rounded-xl p-4 mb-6">
            <h2 class="font-bold mb-3">Transfer ke:</h2>
            @foreach($rekenings as $rek)
                <div class="mb-2">
                    <p class="font-semibold">{{ $rek->nama_bank }}</p>
                    <p class="font-mono">{{ $rek->nomor_rekening }}</p>
                    <p class="text-sm text-gray-600">a.n. {{ $rek->atas_nama }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('pesanan.bayar.submit', $pesanan->kode_unik) }}" method="POST" enctype="multipart/form-data" class="border rounded-xl p-6 space-y-4">
        @csrf

        <div class="rounded-xl border-2 border-amber-400 bg-gradient-to-r from-amber-50 via-orange-50 to-amber-100 px-4 py-3 mb-4 shadow-sm">
            <p class="flex items-start gap-2 text-center sm:text-left">
                <span class="text-amber-600 text-lg shrink-0" aria-hidden="true">⚠️</span>
                <span class="text-sm sm:text-base font-bold text-amber-900 leading-snug">
                    TIDAK MENERIMA TRANSFER/PEMBAYARAN VIA APLIKASI <span class="text-orange-600 underline decoration-2 underline-offset-2">DANA</span>
                </span>
            </p>
        </div>

        <div>
            <label class="block font-semibold mb-2">Jenis Pembayaran</label>
            @foreach(config('produksi.jenis_pembayaran') as $jenis)
                <label class="flex items-center gap-2 mb-2">
                    <input type="radio" name="jenis_pembayaran" value="{{ $jenis }}" required>
                    {{ $jenis }}
                </label>
            @endforeach
        </div>

        <div>
            <label class="block font-semibold mb-2">Upload Bukti Transfer</label>
            <p class="text-sm text-gray-500 mb-2">Wajib untuk DP dan Lunas</p>
            <input type="file" name="bukti_transfer" accept="image/*" class="w-full border rounded p-2">
        </div>

        <button type="submit" class="bg-brand text-white px-6 py-3 rounded-xl w-full">Kirim Pembayaran</button>
    </form>

</div>

@endsection
