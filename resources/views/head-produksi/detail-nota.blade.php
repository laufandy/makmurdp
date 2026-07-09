@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">
        Detail Nota
    </h1>

    <div class="mb-4">

        <p>
            <b>Kode Nota :</b>
            {{ $pesanan->kode_unik }}
        </p>

        <p>
            <b>Customer :</b>
            {{ $pesanan->nama_customer }}
        </p>

        <p>
            <b>Nomor HP :</b>
            {{ $pesanan->nomor_hp }}
        </p>

        <p>
            <b>Status :</b>
            {{ $pesanan->status }}
        </p>

    </div>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead class="bg-gray-100">

            <tr>

                <th class="border p-2">
                    Produk
                </th>

                <th class="border p-2">
                    Qty
                </th>

                <th class="border p-2">
                    Ukuran
                </th>

                <th class="border p-2">
                    Harga
                </th>

                <th class="border p-2">
                    Status
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($pesanan->detailPesanans as $item)

            <tr>

                <td class="border p-2">
                    {{ $item->produk->nama_produk }}
                </td>

                <td class="border p-2">
                    {{ $item->qty }}
                </td>

                <td class="border p-2">
                    {{ $item->ukuran }}
                </td>

                <td class="border p-2">
                    Rp {{ number_format($item->harga) }}
                </td>

                <td class="border p-2">
                    {{ $item->status }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>
    </div>

</div>

@endsection