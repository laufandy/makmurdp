@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-2">
        Master Pelanggan
    </h1>

    <p class="text-gray-600 text-sm mb-6">
        Cari pelanggan berdasarkan nama, nomor HP, atau email. Reset password untuk pelanggan yang lupa password.
    </p>

    @if(session('password_baru'))
        <div class="bg-green-50 border border-green-400 text-green-800 px-4 py-4 rounded-xl mb-6">
            <p class="font-bold mb-2">
                Password berhasil direset untuk {{ session('reset_pelanggan_nama') }} ({{ session('reset_pelanggan_hp') }})
            </p>
            <p class="mb-1">
                Password baru:
                <code class="bg-white border px-2 py-1 rounded font-mono text-lg select-all">{{ session('password_baru') }}</code>
            </p>
            <p class="text-sm text-green-700 mb-4">
                Password hanya ditampilkan sekali. Salin sekarang atau kirim ke pelanggan via WhatsApp.
            </p>
            <a
                href="{{ session('wa_pelanggan_url') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition">

                <i class="fa-brands fa-whatsapp"></i>
                Kirim ke WhatsApp Pelanggan

            </a>
        </div>
    @endif

    <form action="/master-pelanggan" method="GET" class="border rounded-xl p-4 mb-6 bg-gray-50 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-semibold mb-1">Cari</label>
            <input
                type="text"
                name="cari"
                value="{{ $cari }}"
                placeholder="Cari nama, nomor HP, atau email"
                class="w-full border rounded-lg p-2 text-sm">
        </div>
        <button type="submit" class="bg-brand text-white px-4 py-2 rounded text-sm font-semibold">
            Cari
        </button>
        @if($cari !== '')
            <a href="/master-pelanggan" class="border px-4 py-2 rounded text-sm font-semibold hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead>
            <tr>
                <th class="border p-2 text-left">Nama</th>
                <th class="border p-2 text-left">Nomor HP</th>
                <th class="border p-2 text-left">Email</th>
                <th class="border p-2 text-left">Terdaftar</th>
                <th class="border p-2 text-left">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($pelanggans as $pelanggan)

                <tr>
                    <td class="border p-2">{{ $pelanggan->nama }}</td>
                    <td class="border p-2">{{ $pelanggan->nomor_hp }}</td>
                    <td class="border p-2">{{ $pelanggan->email }}</td>
                    <td class="border p-2">{{ $pelanggan->created_at?->format('d/m/Y') }}</td>
                    <td class="border p-2">
                        <form
                            action="/master-pelanggan/{{ $pelanggan->id }}/reset-password"
                            method="POST"
                            class="inline">

                            @csrf

                            <button
                                type="submit"
                                class="text-amber-600 font-semibold hover:underline"
                                onclick="return confirm('Reset password untuk {{ $pelanggan->nama }}? Password baru akan digenerate otomatis.')">

                                Reset Password

                            </button>

                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="border p-4 text-center text-gray-500">
                        @if($cari !== '')
                            Tidak ada pelanggan yang cocok dengan pencarian.
                        @else
                            Belum ada data pelanggan.
                        @endif
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>
    </div>

    @if($pelanggans->hasPages())
        <div class="mt-6">
            {{ $pelanggans->links() }}
        </div>
    @endif

</div>

@endsection
