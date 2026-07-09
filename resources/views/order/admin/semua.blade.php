@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Semua Order</h1>
    <p class="text-gray-600 text-sm mb-6">Cari dan filter pesanan berdasarkan kriteria di bawah.</p>

    <form action="{{ route('order.admin.semua') }}" method="GET" class="border rounded-xl p-4 mb-6 bg-gray-50 space-y-4">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Nama Pemesan</label>
                <input
                    type="text"
                    name="nama"
                    value="{{ $filters['nama'] ?? '' }}"
                    placeholder="Nama customer"
                    class="w-full border rounded-lg p-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Kode Unik</label>
                <input
                    type="text"
                    name="kode"
                    value="{{ $filters['kode'] ?? '' }}"
                    placeholder="JQEGJFKOCV"
                    class="w-full border rounded-lg p-2 text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nomor WhatsApp</label>
                <input
                    type="text"
                    name="nomor_hp"
                    value="{{ $filters['nomor_hp'] ?? '' }}"
                    placeholder="08xxxxxxxxxx"
                    class="w-full border rounded-lg p-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Status Order</label>
                <select name="status" class="w-full border rounded-lg p-2 text-sm">
                    <option value="">Semua status</option>
                    @foreach($statusOrder as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Status Pembayaran</label>
                <select name="status_pembayaran" class="w-full border rounded-lg p-2 text-sm">
                    <option value="">Semua</option>
                    @foreach(config('produksi.status_pembayaran') as $sp)
                        <option value="{{ $sp }}" @selected(($filters['status_pembayaran'] ?? '') === $sp)>{{ $sp }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Folder Cetak</label>
                <input
                    type="text"
                    name="folder_cetak"
                    value="{{ $filters['folder_cetak'] ?? '' }}"
                    placeholder="Nama folder"
                    class="w-full border rounded-lg p-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Tanggal Dari</label>
                <input
                    type="date"
                    name="tanggal_dari"
                    value="{{ $filters['tanggal_dari'] ?? '' }}"
                    class="w-full border rounded-lg p-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Tanggal Sampai</label>
                <input
                    type="date"
                    name="tanggal_sampai"
                    value="{{ $filters['tanggal_sampai'] ?? '' }}"
                    class="w-full border rounded-lg p-2 text-sm">
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="bg-brand text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-brand-dark transition">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
            </button>
            <a href="{{ route('order.admin.semua') }}" class="border px-5 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition">
                Reset
            </a>
        </div>
    </form>

    <p class="text-sm text-gray-600 mb-4">
        Menampilkan <b>{{ $pesanans->total() }}</b> order
        @if(collect($filters)->filter()->isNotEmpty())
            sesuai filter
        @endif
    </p>

    @if($pesanans->count())
        <div class="overflow-x-auto">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">Kode Unik</th>
                        <th class="border p-2 text-left">Customer</th>
                        <th class="border p-2 text-left">Input oleh</th>
                        <th class="border p-2 text-left">Status</th>
                        <th class="border p-2 text-left">Pembayaran</th>
                        <th class="border p-2 text-right">Total</th>
                        <th class="border p-2">Tanggal</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $pesanan)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                            <td class="border p-2">
                                {{ $pesanan->nama_customer }}
                                <div class="text-gray-500 text-xs">{{ $pesanan->nomor_hp }}</div>
                            </td>
                            <td class="border p-2 text-xs">
                                @if($pesanan->dibuatOleh)
                                    <span class="text-violet-700">{{ $pesanan->dibuatOleh->name }}</span>
                                @else
                                    <span class="text-gray-400">Website</span>
                                @endif
                            </td>
                            <td class="border p-2">
                                @include('order._status-badge', ['pesanan' => $pesanan, 'size' => 'sm'])
                            </td>
                            <td class="border p-2">{{ $pesanan->status_pembayaran ?? '-' }}</td>
                            <td class="border p-2 text-right whitespace-nowrap">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td class="border p-2 text-center whitespace-nowrap">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                            <td class="border p-2 text-center">
                                <a href="{{ route('order.admin.detail', $pesanan->id) }}" class="text-brand hover:underline font-semibold">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pesanans->links() }}
        </div>
    @else
        <p class="text-gray-600 border rounded-xl p-6 text-center">
            Tidak ada order yang sesuai filter.
        </p>
    @endif
</div>

@endsection
