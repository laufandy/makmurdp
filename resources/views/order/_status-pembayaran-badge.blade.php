@php
    $status = $status ?? $pesanan->status_pembayaran ?? '-';
    $badgeClass = match ($status) {
        'Lunas' => 'bg-green-100 text-green-800 ring-green-200',
        'DP' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'Belum Lunas' => 'bg-red-100 text-red-800 ring-red-200',
        'Bayar Saat Ambil' => 'bg-sky-100 text-sky-800 ring-sky-200',
        default => 'bg-gray-100 text-gray-700 ring-gray-200',
    };

    $sizeClass = match ($size ?? 'sm') {
        'md' => 'px-4 py-1.5 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
        default => 'px-3 py-1 text-xs',
    };
@endphp

<span class="inline-flex items-center font-semibold rounded-full ring-1 ring-inset whitespace-nowrap {{ $badgeClass }} {{ $sizeClass }}">
    {{ $status }}
</span>
