<header class="border-b bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-center justify-between gap-4 py-3">

            <div class="flex items-center gap-3">
                @auth
                    <button
                        type="button"
                        data-drawer-toggle="staff-drawer"
                        class="lg:hidden border px-3 py-2 rounded-lg hover:bg-gray-100 min-h-[44px] min-w-[44px] flex items-center justify-center"
                        aria-label="Buka menu">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                @endauth

                <div class="flex-shrink-0">
                    <img
                        src="{{ asset('gambar/logo/logo-makmur.png') }}"
                        alt="Makmur Digital Printing"
                        class="h-12 lg:h-16">
                </div>
            </div>

            @auth
                <div class="flex items-center gap-2 sm:gap-4">
                    <span class="font-semibold text-gray-700 text-sm sm:text-base truncate max-w-[120px] sm:max-w-none">
                        {{ Auth::user()->name }}
                        <span class="hidden sm:inline text-sm text-gray-500 font-normal">
                            ({{ Auth::user()->divisi }})
                        </span>
                    </span>

                    <a
                        href="/logout"
                        class="border border-red-200 px-3 sm:px-5 py-2 rounded-full font-semibold text-red-600 hover:bg-red-50 transition text-sm min-h-[44px] flex items-center">
                        Logout
                    </a>
                </div>
            @endauth

        </div>

    </div>
</header>
