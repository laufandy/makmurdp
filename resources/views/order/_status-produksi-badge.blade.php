@php
    $inMaintenance = $maintenance ?? false;

    $badgeClass = $inMaintenance
        ? 'bg-red-100 text-red-800 ring-red-200'
        : match ($status ?? '') {
            \App\Models\DetailPesanan::STATUS_PROSES => 'bg-sky-100 text-sky-800 ring-sky-200',
            \App\Models\DetailPesanan::STATUS_SELESAI_PRODUKSI => 'bg-amber-100 text-amber-800 ring-amber-200',
            \App\Models\DetailPesanan::STATUS_SELESAI_FINISHING => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            default => 'bg-gray-100 text-gray-700 ring-gray-200',
        };

    $label = $inMaintenance ? 'Maintenance' : ($status ?? '-');
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ring-1 ring-inset whitespace-nowrap {{ $badgeClass }}">
    {{ $label }}
</span>
