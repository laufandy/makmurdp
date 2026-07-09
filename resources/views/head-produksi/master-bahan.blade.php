@extends('head-produksi.layout')
@section('isi-dashboard')

<div class="max-w-7xl mx-auto p-8">

    <h1 class="text-4xl font-bold mb-8">
        Master Bahan
    </h1>

    <form
        action="/master-bahan"
        method="POST"
        class="border p-6 rounded-xl mb-8">

        @csrf

        <div class="grid md:grid-cols-4 gap-4">

            <input
                type="text"
                name="nama_bahan"
                placeholder="Nama Bahan"
                class="border p-3 rounded">

            <select
    name="satuan"
    class="border p-3 rounded">

    <option value="">
        Pilih Satuan
    </option>

    <option value="m²">
        Meter Persegi (m²)
    </option>

    <option value="meter">
        Meter
    </option>

    <option value="lembar">
        Lembar
    </option>

    <option value="pcs">
        PCS
    </option>

    <option value="set">
        Set
    </option>

    <option value="paket">
        Paket
    </option>

</select>

            <input
                type="number"
                name="harga"
                placeholder="Harga"
                class="border p-3 rounded">

            <button
                class="bg-brand text-white rounded px-4">

                Simpan

            </button>

        </div>

        <textarea
            name="keterangan"
            placeholder="Keterangan"
            class="border p-3 rounded w-full mt-4"></textarea>

    </form>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead>

            <tr class="bg-gray-100">

                <th class="border p-3">Nama</th>
                <th class="border p-3">Satuan</th>
                <th class="border p-3">Harga</th>
                <th class="border p-3">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($bahans as $bahan)

                <tr>

                    <td class="border p-3">
                        {{ $bahan->nama_bahan }}
                    </td>

                    <td class="border p-3">
                        {{ $bahan->satuan }}
                    </td>

                    <td class="border p-3">
                        Rp {{ number_format($bahan->harga,0,',','.') }}
                    </td>

                    <td class="border p-3">

    <button
        onclick="bukaEdit(
            '{{ $bahan->id }}',
            '{{ $bahan->nama_bahan }}',
            '{{ $bahan->satuan }}',
            '{{ $bahan->harga }}',
            '{{ $bahan->keterangan }}'
        )"
        class="text-brand mr-3">

        Edit

    </button>

    <form
        action="/master-bahan/{{ $bahan->id }}"
        method="POST"
        class="inline">

        @csrf
        @method('DELETE')

        <button class="text-red-600">

            Hapus

        </button>

    </form>

</td>

                </tr>

            @endforeach

        </tbody>

    </table>
    </div>

</div>

<div
    id="modalEdit"
    class="hidden fixed inset-0 bg-brand/50 flex items-center justify-center">

    <div class="bg-white p-6 rounded-xl w-full max-w-xl">

        <h2 class="text-2xl font-bold mb-4">

            Edit Bahan

        </h2>

        <form
            id="formEdit"
            method="POST">

            @csrf
            @method('PUT')

            <input
                id="edit_nama"
                name="nama_bahan"
                class="border p-3 rounded w-full mb-3">

            <select
                id="edit_satuan"
                name="satuan"
                class="border p-3 rounded w-full mb-3">

                <option value="m²">Meter Persegi (m²)</option>
                <option value="meter">Meter</option>
                <option value="lembar">Lembar</option>
                <option value="pcs">PCS</option>
                <option value="set">Set</option>
                <option value="paket">Paket</option>

            </select>

            <input
                id="edit_harga"
                name="harga"
                type="number"
                class="border p-3 rounded w-full mb-3">

            <textarea
                id="edit_keterangan"
                name="keterangan"
                class="border p-3 rounded w-full mb-3"></textarea>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-brand text-white px-4 py-2 rounded">

                    Simpan

                </button>

                <button
                    type="button"
                    onclick="tutupEdit()"
                    class="border px-4 py-2 rounded">

                    Batal

                </button>

            </div>

        </form>

    </div>

</div>

<script>

function bukaEdit(id,nama,satuan,harga,keterangan)
{
    document
        .getElementById('modalEdit')
        .classList.remove('hidden');

    document
        .getElementById('formEdit')
        .action = '/master-bahan/' + id;

    document
        .getElementById('edit_nama')
        .value = nama;

    document
        .getElementById('edit_satuan')
        .value = satuan;

    document
        .getElementById('edit_harga')
        .value = harga;

    document
        .getElementById('edit_keterangan')
        .value = keterangan;
}

function tutupEdit()
{
    document
        .getElementById('modalEdit')
        .classList.add('hidden');
}

</script>

@endsection