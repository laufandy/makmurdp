@php
    $a3Open = request()->is('master-a3-bahan*', 'master-a3-finishing*', 'master-a3-harga*', 'master-a3-finishing-harga*');
    $bannerOpen = request()->is('master-banner-bahan*', 'master-banner-finishing*', 'master-banner-harga*', 'master-banner-finishing-harga*');
    $dtfOpen = request()->is(
        'master-dtf-bahan*',
        'master-dtf-finishing',
        'master-dtf-finishing/*',
        'master-dtf-harga*',
        'master-dtf-finishing-harga*'
    );
    $indoorOpen = request()->is(
        'master-indoor-bahan*',
        'master-indoor-finishing',
        'master-indoor-finishing/*',
        'master-indoor-harga*',
        'master-indoor-finishing-harga*'
    );
    $textileOpen = request()->is(
        'master-textile-bahan*',
        'master-textile-finishing',
        'master-textile-finishing/*',
        'master-textile-harga*',
        'master-textile-finishing-harga*'
    );
    $cuttingOpen = request()->is(
        'master-cutting-bahan*',
        'master-cutting-finishing',
        'master-cutting-finishing/*',
        'master-cutting-harga*',
        'master-cutting-finishing-harga*'
    );
@endphp

<div class="bg-white rounded-2xl shadow-lg border border-l-4 border-l-brand p-6 lg:sticky lg:top-6">

    <h2 class="text-xl lg:text-2xl font-bold mb-6 text-center text-brand">
        {{ Auth::user()?->divisi ?? 'Panel Staff' }}
    </h2>

    <nav class="space-y-2">

        @auth
            @include('order._sidebar')

            @if(Auth::user()->divisi === 'Head Produksi')
                <a
                    href="/head-produksi"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('head-produksi') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-house mr-2 w-4 text-sky-500"></i>
                    Dashboard
                </a>

                <a
                    href="/master-karyawan"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('master-karyawan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-users mr-2 w-4 text-violet-500"></i>
                    Master Karyawan
                </a>

                <a
                    href="/master-pelanggan"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('master-pelanggan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-user-group mr-2 w-4 text-teal-500"></i>
                    Master Pelanggan
                </a>

                <a
                    href="/master-paket-produk"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('master-paket-produk*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-box mr-2 w-4 text-amber-500"></i>
                    Master Paket Produk
                </a>

                <a
                    href="/master-slider-banner"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('master-slider-banner*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-images mr-2 w-4 text-pink-500"></i>
                    Slider Beranda
                </a>

                <details class="group" @if($bannerOpen) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $bannerOpen ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-flag mr-2 w-4 text-rose-500"></i>
                            Master Banner
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-banner-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-banner-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-banner-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-banner-finishing', 'master-banner-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-banner-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-banner-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-banner-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-banner-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <details class="group" @if($dtfOpen) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $dtfOpen ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-shirt mr-2 w-4 text-fuchsia-500"></i>
                            Master DTF
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-dtf-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-dtf-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-dtf-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-dtf-finishing', 'master-dtf-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-dtf-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-dtf-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-dtf-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-dtf-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <details class="group" @if($indoorOpen) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $indoorOpen ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-building mr-2 w-4 text-blue-500"></i>
                            Master Indoor
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-indoor-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-indoor-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-indoor-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-indoor-finishing', 'master-indoor-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-indoor-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-indoor-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-indoor-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-indoor-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <details class="group" @if($textileOpen) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $textileOpen ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-shirt mr-2 w-4 text-rose-500"></i>
                            Master Textile
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-textile-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-textile-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-textile-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-textile-finishing', 'master-textile-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-textile-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-textile-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-textile-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-textile-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <details class="group" @if($cuttingOpen) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $cuttingOpen ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-cut mr-2 w-4 text-orange-500"></i>
                            Master Cutting
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-cutting-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-cutting-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-cutting-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-cutting-finishing', 'master-cutting-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-cutting-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-cutting-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-cutting-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-cutting-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <details class="group" @if($a3Open) open @endif>
                    <summary class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ $a3Open ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <span>
                            <i class="fa-solid fa-print mr-2 w-4 text-indigo-500"></i>
                            Master A3
                        </span>
                        <i class="fa-solid fa-chevron-down chevron-icon text-xs text-gray-400 transition-transform"></i>
                    </summary>
                    <div class="ml-4 mt-1 space-y-1 border-l-2 border-brand/20 pl-3">
                        <a href="/master-a3-bahan" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-a3-bahan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-file-lines mr-2 w-4 text-cyan-500"></i> Bahan
                        </a>
                        <a href="/master-a3-finishing" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-a3-finishing', 'master-a3-finishing/*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-scissors mr-2 w-4 text-purple-500"></i> Finishing
                        </a>
                        <a href="/master-a3-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-a3-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-tags mr-2 w-4 text-emerald-500"></i> Harga
                        </a>
                        <a href="/master-a3-finishing-harga" class="block px-4 py-2 rounded-lg text-sm hover:bg-brand-light hover:text-brand transition {{ request()->is('master-a3-finishing-harga*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                            <i class="fa-solid fa-coins mr-2 w-4 text-yellow-500"></i> Finishing Harga
                        </a>
                    </div>
                </details>

                <a
                    href="/nota-pesanan"
                    class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('nota-pesanan*', 'detail-nota*', 'tambah-pesanan*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <i class="fa-solid fa-receipt mr-2 w-4 text-teal-500"></i>
                    Nota Pesanan
                </a>

                <a
                    href="{{ route('order.head.qc') }}"
                    class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('order/head/qc*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                    <span>
                        <i class="fa-solid fa-truck mr-2 w-4 text-orange-500"></i>
                        Tracking Produksi
                    </span>
                    @include('order._qc-badge')
                </a>

                <div class="border-t border-gray-200 mt-4 pt-4">
                    <a
                        href="{{ route('config-toko.index') }}"
                        class="block px-4 py-3 rounded-xl hover:bg-brand-light hover:text-brand transition min-h-[44px] {{ request()->is('config-toko*') ? 'bg-brand-light text-brand font-semibold' : '' }}">
                        <i class="fa-solid fa-gear mr-2 w-4 text-gray-500"></i>
                        Config Toko
                    </a>
                </div>
            @endif
        @endauth

    </nav>

    <div class="border-t mt-6 pt-4">
        <a
            href="/logout"
            class="block px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition min-h-[44px]">
            <i class="fa-solid fa-right-from-bracket mr-2 w-4 text-red-500"></i>
            Logout
        </a>
    </div>

</div>
