@extends('tata-letak.utama')

@section('konten')

<div class="max-w-6xl mx-auto py-10 px-4">

    <h1 class="text-3xl font-bold mb-6">Pesanan Saya</h1>

    @if($pesanans->count())

        <div class="space-y-4">
            @foreach($pesanans as $pesanan)
                <div class="border rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="font-mono font-bold text-brand">{{ $pesanan->kode_unik }}</p>
                        <p class="text-gray-600 text-sm">{{ $pesanan->created_at->format('d M Y H:i') }}</p>
                        <p class="mt-1">Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-left md:text-right">
                        @php
                            $status = $pesanan->status;
                            $badgeClass = match ($status) {
                                \App\Models\Pesanan::STATUS_REVIEW_ADMIN => 'bg-amber-100 text-amber-800',
                                \App\Models\Pesanan::STATUS_REVIEW_KASIR => 'bg-fuchsia-100 text-fuchsia-800',
                                \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN => 'bg-sky-100 text-sky-800',
                                \App\Models\Pesanan::STATUS_PRODUKSI => 'bg-emerald-100 text-emerald-800',
                                \App\Models\Pesanan::STATUS_REVIEW_HEAD_PRODUKSI => 'bg-violet-100 text-violet-800',
                                \App\Models\Pesanan::STATUS_PELUNASAN_ORDER => 'bg-orange-100 text-orange-800',
                                \App\Models\Pesanan::STATUS_ORDER_SELESAI => 'bg-green-100 text-green-800',
                                \App\Models\Pesanan::STATUS_MAINTENANCE => 'bg-red-100 text-red-800',
                                \App\Models\Pesanan::STATUS_ORDER_DIAMBIL => 'bg-gray-100 text-gray-700',
                                default => 'bg-amber-100 text-amber-800',
                            };
                        @endphp

                        <div class="flex items-center justify-start md:justify-end gap-2">
                            <span class="text-xs text-gray-500">Status</span>
                            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold {{ $badgeClass }}">
                                {{ $pesanan->labelStatusProduksi() }}
                            </span>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('pesanan.detail', $pesanan->kode_unik) }}" class="text-brand hover:underline">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else

        <div class="border rounded-2xl p-8 text-center text-gray-600">
            Belum ada pesanan.
            <div class="mt-4">
                <a href="/" class="text-brand hover:underline">Mulai belanja</a>
            </div>
        </div>

    @endif

</div>

@endsection
