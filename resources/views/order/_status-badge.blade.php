@php
    $status = $pesanan->status;
    $badgeClass = match ($status) {
        \App\Models\Pesanan::STATUS_REVIEW_ADMIN => 'bg-amber-100 text-amber-800 ring-amber-200',
        \App\Models\Pesanan::STATUS_REVIEW_KASIR => 'bg-fuchsia-100 text-fuchsia-800 ring-fuchsia-200',
        \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN => 'bg-sky-100 text-sky-800 ring-sky-200',
        \App\Models\Pesanan::STATUS_PRODUKSI => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        \App\Models\Pesanan::STATUS_REVIEW_HEAD_PRODUKSI => 'bg-violet-100 text-violet-800 ring-violet-200',
        \App\Models\Pesanan::STATUS_PELUNASAN_ORDER => 'bg-orange-100 text-orange-800 ring-orange-200',
        \App\Models\Pesanan::STATUS_ORDER_SELESAI => 'bg-green-100 text-green-800 ring-green-200',
        \App\Models\Pesanan::STATUS_MAINTENANCE => 'bg-red-100 text-red-800 ring-red-200',
        \App\Models\Pesanan::STATUS_ORDER_DIAMBIL => 'bg-gray-100 text-gray-700 ring-gray-200',
        default => 'bg-amber-100 text-amber-800 ring-amber-200',
    };

    $sizeClass = match ($size ?? 'md') {
        'sm' => 'px-3 py-1 text-xs',
        'lg' => 'px-5 py-2.5 text-base',
        default => 'px-4 py-1.5 text-sm',
    };
@endphp

<span class="inline-flex items-center font-semibold rounded-full ring-1 ring-inset {{ $badgeClass }} {{ $sizeClass }}">
    {{ $pesanan->labelStatusProduksi() }}
</span>
