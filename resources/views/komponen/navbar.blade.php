@php
    $pesanan_belum_selesai = 0;
    if (session('customer_id')) {
        $pesanan_belum_selesai = \App\Models\Pesanan::where('customer_id', session('customer_id'))
            ->where('status', '!=', \App\Models\Pesanan::STATUS_ORDER_DIAMBIL)
            ->count();
    }
    $keranjang_count = count(session('keranjang_items', []));
@endphp

<header class="border-b bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Mobile top bar --}}
        <div class="flex lg:hidden items-center justify-between gap-3 py-3">
            <a href="/" class="flex-shrink-0">
                <img
                    src="{{ asset('gambar/logo/logo-makmur.png') }}"
                    alt="Makmur Digital Printing"
                    class="h-12">
            </a>

            <div class="flex items-center gap-2">
                <a
                    href="/keranjang"
                    class="relative border px-4 py-2 rounded-full hover:bg-gray-100 min-h-[44px] flex items-center">
                    🛒
                    @if($keranjang_count > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                            {{ $keranjang_count }}
                        </span>
                    @endif
                </a>

                <button
                    type="button"
                    data-drawer-toggle="customer-drawer"
                    class="border px-4 py-2 rounded-full hover:bg-gray-100 min-h-[44px] min-w-[44px] flex items-center justify-center"
                    aria-label="Buka menu">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        {{-- Desktop navbar --}}
        <div class="hidden lg:flex items-center gap-4 py-3">

            <div class="flex-shrink-0">
                <a href="/">
                    <img
                        src="{{ asset('gambar/logo/logo-makmur.png') }}"
                        alt="Makmur Digital Printing"
                        class="h-16">
                </a>
            </div>

            <a href="/"
               class="font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 min-h-[44px] flex items-center">
                Beranda
            </a>

            @guest
            <a href="{{ route('lacak.form') }}"
               class="font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 min-h-[44px] flex items-center {{ request()->is('lacak*') ? 'text-brand' : '' }}">
                Lacak Order
            </a>
            @endguest

            <div class="flex-1 w-full max-w-md">
                <input
                    type="text"
                    placeholder="Cari produk..."
                    class="w-full border rounded-full px-3 py-2 text-sm focus:outline-none">
            </div>

            @if(session('customer_id'))
                <a
                    href="{{ route('pesanan.saya') }}"
                    class="relative shrink-0 border px-4 py-2 rounded-full text-sm font-semibold hover:bg-gray-100 whitespace-nowrap min-h-[44px] flex items-center {{ request()->is('pesanan-saya') || request()->is('pesanan/*') ? 'bg-brand-light text-brand' : '' }}">
                    📦 Pesanan Saya
                    @if($pesanan_belum_selesai > 0)
                        <span class="text-brand">({{ $pesanan_belum_selesai }})</span>
                    @endif
                </a>
            @endif

            @if(session('customer_id'))
                <div class="relative customer-menu shrink-0">
                    <button
                        type="button"
                        class="customer-trigger border px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition min-h-[44px]">
                        Halo, {{ session('customer_nama') }}
                    </button>

                    <div class="customer-dropdown hidden absolute right-0 top-full mt-2 w-56 bg-white border rounded-xl shadow-lg z-50">
                        <a href="/profil" class="block px-4 py-3 hover:bg-gray-100 min-h-[44px]">
                            👤 Profil Saya
                        </a>
                        <a href="{{ route('customer.reset-password') }}" class="block px-4 py-3 hover:bg-gray-100 min-h-[44px]">
                            🔑 Reset Password
                        </a>
                        <a href="/customer/logout" class="block px-4 py-3 text-red-600 hover:bg-gray-100 min-h-[44px]">
                            🚪 Logout
                        </a>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login-user') }}"
                    class="border px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition min-h-[44px] flex items-center">
                    Login
                </a>
            @endif

            <a
                href="/keranjang"
                class="relative border px-5 py-2 rounded-full hover:bg-gray-100 min-h-[44px] flex items-center">
                🛒 Keranjang
                @if($keranjang_count > 0)
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                        {{ $keranjang_count }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div id="customer-drawer" data-drawer data-open="false" class="lg:hidden">
        <div data-drawer-overlay class="mobile-drawer-overlay"></div>
        <div class="mobile-drawer-panel mobile-drawer-panel--right p-6">
            <div class="flex items-center justify-between mb-6">
                <span class="font-bold text-lg text-brand">Menu</span>
                <button type="button" data-drawer-close class="p-2 rounded-lg hover:bg-gray-100 min-h-[44px] min-w-[44px]" aria-label="Tutup menu">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <nav class="space-y-1">
                <a href="/" class="block px-4 py-3 rounded-xl hover:bg-gray-100 font-semibold min-h-[44px] {{ request()->is('/') ? 'bg-brand-light text-brand' : '' }}">
                    Beranda
                </a>

                @guest
                <a href="{{ route('lacak.form') }}" class="block px-4 py-3 rounded-xl hover:bg-gray-100 font-semibold min-h-[44px] {{ request()->is('lacak*') ? 'bg-brand-light text-brand' : '' }}">
                    Lacak Order
                </a>
                @endguest

                <div class="px-4 py-2">
                    <input
                        type="text"
                        placeholder="Cari produk..."
                        class="w-full border rounded-full px-3 py-2 text-sm focus:outline-none">
                </div>

                @if(session('customer_id'))
                    <a
                        href="{{ route('pesanan.saya') }}"
                        class="block px-4 py-3 rounded-xl hover:bg-gray-100 font-semibold min-h-[44px] {{ request()->is('pesanan-saya') || request()->is('pesanan/*') ? 'bg-brand-light text-brand' : '' }}">
                        📦 Pesanan Saya
                        @if($pesanan_belum_selesai > 0)
                            <span class="text-brand">({{ $pesanan_belum_selesai }})</span>
                        @endif
                    </a>

                    <a href="/profil" class="block px-4 py-3 rounded-xl hover:bg-gray-100 min-h-[44px]">
                        👤 Profil Saya
                    </a>
                    <a href="{{ route('customer.reset-password') }}" class="block px-4 py-3 rounded-xl hover:bg-gray-100 min-h-[44px]">
                        🔑 Reset Password
                    </a>
                    <a href="/customer/logout" class="block px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 min-h-[44px]">
                        🚪 Logout
                    </a>
                @else
                    <a href="{{ route('login-user') }}" class="block px-4 py-3 rounded-xl hover:bg-gray-100 font-semibold min-h-[44px]">
                        Login
                    </a>
                @endif

                <a href="/keranjang" class="block px-4 py-3 rounded-xl hover:bg-gray-100 font-semibold min-h-[44px]">
                    🛒 Keranjang
                    @if($keranjang_count > 0)
                        <span class="text-brand">({{ $keranjang_count }})</span>
                    @endif
                </a>
            </nav>
        </div>
    </div>
</header>
