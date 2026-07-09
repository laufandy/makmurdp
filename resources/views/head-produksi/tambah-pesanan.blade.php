@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white p-6 rounded-xl">

    <h1 class="text-2xl font-bold mb-6">
        Buat Nota Pesanan
    </h1>

    <form action="/nota-pesanan"
          method="POST">

        @csrf

        <div class="mb-4">

            <label>
                Nama Customer
            </label>

            <input
                type="text"
                name="nama_customer"
                class="w-full border p-2 rounded"
                required>

        </div>

        <div class="mb-4">

            <label>
                Nomor HP
            </label>

            <input
                type="text"
                name="nomor_hp"
                class="w-full border p-2 rounded"
                required>

        </div>

        <hr class="my-6">

        <h2 class="font-bold mb-3">
            Produk
        </h2>

        <div id="produk-container">

            <div class="grid grid-cols-3 gap-3 mb-3 produk-item">

                <select
                    name="produk_id[]"
                    class="border p-2 rounded">

                    @foreach($produks as $produk)

                        <option value="{{ $produk->id }}">
                            {{ $produk->nama_produk }}
                        </option>

                    @endforeach

                </select>

                <input
                    type="number"
                    name="qty[]"
                    placeholder="Qty"
                    class="border p-2 rounded">

                <input
                    type="text"
                    name="ukuran[]"
                    placeholder="Ukuran"
                    class="border p-2 rounded">

            </div>

        </div>

        <button
            type="button"
            onclick="tambahProduk()"
            class="bg-green-600 text-white px-4 py-2 rounded">

            + Tambah Produk

        </button>

        <button
            class="mt-6 bg-brand text-white px-4 py-2 rounded">

            Simpan Nota

        </button>

    </form>

</div>

<script>

function tambahProduk()
{
    let item =
        document.querySelector(
            '.produk-item'
        );

    let clone =
        item.cloneNode(true);

    document
        .getElementById(
            'produk-container'
        )
        .appendChild(clone);
}

</script>

@endsection