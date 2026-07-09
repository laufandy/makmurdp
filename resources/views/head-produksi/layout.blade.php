@extends('tata-letak.staff')

@section('konten')

<div class="max-w-7xl mx-auto py-4 lg:py-8 px-4">

    <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-8">

        {{-- Desktop sidebar --}}
        <aside class="hidden lg:block">
            @include('komponen.sidebar-staff')
        </aside>

        {{-- Content --}}
        <main class="min-w-0">
            @yield('isi-dashboard')
        </main>

    </div>

</div>

{{-- Mobile drawer --}}
<div id="staff-drawer" data-drawer data-open="false" class="lg:hidden">
    <div data-drawer-overlay class="mobile-drawer-overlay"></div>
    <div class="mobile-drawer-panel mobile-drawer-panel--left p-4">
        <div class="flex items-center justify-between mb-4">
            <span class="font-bold text-lg text-brand">Menu Staff</span>
            <button type="button" data-drawer-close class="p-2 rounded-lg hover:bg-gray-100 min-h-[44px] min-w-[44px]" aria-label="Tutup menu">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        @include('komponen.sidebar-staff')
    </div>
</div>

@endsection
