@php
    $divisi = Auth::user()?->divisi;
@endphp

@if($divisi === 'Admin')
    <a href="{{ route('order.admin.index') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.admin.index') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-clipboard-check mr-2 w-4 text-amber-500"></i>
        Review Admin
    </a>
    <a href="{{ route('order.admin.buat-pesanan.index') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.admin.buat-pesanan.*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-cart-plus mr-2 w-4 text-violet-500"></i>
            Buat Pesanan
        </span>
        @if(($adminKeranjangCount ?? 0) > 0)
            <span class="bg-violet-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $adminKeranjangCount }}</span>
        @endif
    </a>
    <a href="{{ route('order.admin.ambil') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.admin.ambil') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-box-open mr-2 w-4 text-green-500"></i>
            Antrian Pengambilan
        </span>
        @include('order._ambil-badge')
    </a>
    <a href="{{ route('order.admin.semua') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/semua*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-list mr-2 w-4 text-sky-500"></i>
        Semua Order
    </a>
    <a href="{{ route('rekening.index') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('master-rekening-bank*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-building-columns mr-2 w-4 text-emerald-500"></i>
        Master Rekening
    </a>
@endif

@if($divisi === 'Kasir')
    <a href="{{ route('order.kasir.index') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.kasir.index') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-cash-register mr-2 w-4 text-green-500"></i>
        Review Kasir
    </a>
    <a href="{{ route('order.kasir.pelunasan') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.kasir.pelunasan') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-money-bill-wave mr-2 w-4 text-amber-500"></i>
            Pelunasan Order
        </span>
        @include('order._pelunasan-badge')
    </a>
    <a href="{{ route('order.kasir.ambil') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->routeIs('order.kasir.ambil') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-box-open mr-2 w-4 text-green-500"></i>
            Antrian Pengambilan
        </span>
        @include('order._ambil-badge')
    </a>
    <a href="{{ route('order.kasir.penjualan') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/kasir/penjualan') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-chart-line mr-2 w-4 text-blue-500"></i>
        Data Penjualan
    </a>
@endif

@if(in_array($divisi, config('produksi.divisi_produksi'), true))
    <a href="{{ route('order.produksi.index') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/produksi*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-industry mr-2 w-4 text-orange-500"></i>
        Antrian Produksi
    </a>
@endif

@if($divisi === 'Head Produksi')
    <a href="{{ route('order.head.qc') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/head/qc*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-check-double mr-2 w-4 text-green-500"></i>
            QC Order
        </span>
        @include('order._qc-badge')
    </a>
    <a href="{{ route('order.head.produksi') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/head/produksi*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <i class="fa-solid fa-industry mr-2 w-4 text-orange-500"></i>
        Proses Produksi
    </a>
    <a href="{{ route('order.head.maintenance') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/head/maintenance*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
        <span>
            <i class="fa-solid fa-wrench mr-2 w-4 text-red-500"></i>
            Maintenance
        </span>
        @if(($antrianMaintenance ?? 0) > 0)
            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $antrianMaintenance }}</span>
        @endif
    </a>
@endif

<a href="{{ route('order.lacak.form') }}" class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition {{ request()->is('order/lacak*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
    <i class="fa-solid fa-magnifying-glass mr-2 w-4 text-violet-500"></i>
    Lacak Order
</a>
