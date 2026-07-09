@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Master Paket Produk
        </h1>

        <a href="/master-paket-produk/create"
            class="bg-brand text-white px-4 py-2 rounded">
            + Tambah Paket Produk
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead class="bg-gray-100">

                <tr>

                    <th class="border p-2">Gambar</th>
                    <th class="border p-2">Kategori</th>
                    <th class="border p-2">Nama Paket</th>
                    <th class="border p-2">Divisi Produksi</th>
                    <th class="border p-2">Jenis Hitung</th>
                    <th class="border p-2">Harga</th>
                    <th class="border p-2">Unggulan</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($paketProduks as $paketProduk)

                    <tr>

                        <td class="border p-2 text-center">

                            @if($paketProduk->gambar)

                                <img
                                    src="{{ asset('storage/' . $paketProduk->gambar) }}"
                                    class="w-20 h-20 object-cover rounded mx-auto">

                            @else

                                <span class="text-gray-400">
                                    Tidak ada gambar
                                </span>

                            @endif

                        </td>

                        <td class="border p-2">
                            {{ $paketProduk->kategori }}
                        </td>

                        <td class="border p-2">
                            {{ $paketProduk->nama_produk }}
                        </td>

                        <td class="border p-2">
                            {{ $paketProduk->labelDivisiProduksi() ?? '—' }}
                        </td>

                        <td class="border p-2">
                            {{ $paketProduk->jenis_perhitungan }}
                        </td>

                        <td class="border p-2">
                            Rp {{ number_format($paketProduk->harga_dasar) }}
                        </td>

                        <td class="border p-2 text-center">

                            @if($paketProduk->unggulan)

                                ⭐

                            @else

                                -

                            @endif

                        </td>

                        <td class="border p-2">

                            @if($paketProduk->aktif)

                                <span class="text-green-600 font-semibold">
                                    Aktif
                                </span>

                            @else

                                <span class="text-red-600 font-semibold">
                                    Nonaktif
                                </span>

                            @endif

                        </td>

                        <td class="border p-2">

                            <a
                                href="/master-paket-produk/{{ $paketProduk->id }}/edit"
                                class="text-brand font-semibold">

                                Edit

                            </a>

                            |

                            <form
                                action="/master-paket-produk/{{ $paketProduk->id }}/toggle"
                                method="POST"
                                class="inline">

                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="text-orange-600 font-semibold">

                                    {{ $paketProduk->aktif ? 'Nonaktifkan' : 'Aktifkan' }}

                                </button>

                            </form>

                            |

                            <form
                                action="/master-paket-produk/{{ $paketProduk->id }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Yakin hapus paket produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-red-600 font-semibold">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="9"
                            class="text-center p-4">

                            Belum ada paket produk

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
