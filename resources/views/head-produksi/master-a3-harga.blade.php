@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Master A3 Harga
        </h1>

    </div>

    <form
        action="/master-a3-harga"
        method="POST"
        class="grid md:grid-cols-5 gap-3 mb-6">

        @csrf

        <select
            name="a3_bahan_id"
            class="border rounded-lg p-3"
            required>

            <option value="">
                Pilih Bahan
            </option>

            @foreach($bahans as $bahan)

                <option value="{{ $bahan->id }}">

                    {{ $bahan->nama_bahan }}

                </option>

            @endforeach

        </select>

        <select
            name="sisi"
            class="border rounded-lg p-3"
            required>

            <option value="1 Sisi">
                1 Sisi
            </option>

            <option value="2 Sisi">
                2 Sisi
            </option>

        </select>

        <input
            type="number"
            name="qty_min"
            placeholder="Qty Min"
            class="border rounded-lg p-3"
            required>

        <input
            type="number"
            name="qty_max"
            placeholder="Qty Max"
            class="border rounded-lg p-3"
            required>

        <input
            type="number"
            name="harga"
            placeholder="Harga"
            class="border rounded-lg p-3"
            required>

        <button
            class="bg-brand hover:bg-brand-dark text-white px-5 py-3 rounded-lg md:col-span-5">

            Simpan Harga

        </button>

    </form>

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead>

                <tr class="bg-gray-100">

                    <th class="border p-3">
                        Bahan
                    </th>

                    <th class="border p-3">
                        Sisi
                    </th>

                    <th class="border p-3">
                        Qty
                    </th>

                    <th class="border p-3">
                        Harga
                    </th>

                    <th class="border p-3">
                        Status
                    </th>

                    <th class="border p-3">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($hargas as $harga)

                <tr>

                    <form
                        action="/master-a3-harga/{{ $harga->id }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <td class="border p-3">

                            <select
                                name="a3_bahan_id"
                                class="border rounded p-2">

                                @foreach($bahans as $bahan)

                                    <option
                                        value="{{ $bahan->id }}"
                                        {{ $harga->a3_bahan_id == $bahan->id ? 'selected' : '' }}>

                                        {{ $bahan->nama_bahan }}

                                    </option>

                                @endforeach

                            </select>

                        </td>

                        <td class="border p-3">

                            <select
                                name="sisi"
                                class="border rounded p-2">

                                <option
                                    value="1 Sisi"
                                    {{ $harga->sisi == '1 Sisi' ? 'selected' : '' }}>

                                    1 Sisi

                                </option>

                                <option
                                    value="2 Sisi"
                                    {{ $harga->sisi == '2 Sisi' ? 'selected' : '' }}>

                                    2 Sisi

                                </option>

                            </select>

                        </td>

                        <td class="border p-3">

                            <div class="flex gap-2">

                                <input
                                    type="number"
                                    name="qty_min"
                                    value="{{ $harga->qty_min }}"
                                    class="border rounded p-1 w-20">

                                <input
                                    type="number"
                                    name="qty_max"
                                    value="{{ $harga->qty_max }}"
                                    class="border rounded p-1 w-20">

                            </div>

                        </td>

                        <td class="border p-3">

                            <input
                                type="number"
                                name="harga"
                                value="{{ $harga->harga }}"
                                class="border rounded p-1 w-32">

                        </td>

                        <td class="border p-3 text-center">

                            @if($harga->aktif)

                                <span class="text-green-600 font-semibold">
                                    Aktif
                                </span>

                            @else

                                <span class="text-red-600 font-semibold">
                                    Nonaktif
                                </span>

                            @endif

                        </td>

                        <td class="border p-3">

                            <div class="flex gap-3">

                                <button
                                    class="text-brand font-semibold">

                                    Update

                                </button>

                    </form>

                                <form
                                    action="/master-a3-harga/{{ $harga->id }}/toggle"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <button
                                        class="text-orange-600 font-semibold">

                                        {{ $harga->aktif ? 'Nonaktifkan' : 'Aktifkan' }}

                                    </button>

                                </form>

                                <form
                                    action="/master-a3-harga/{{ $harga->id }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin hapus harga ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="text-red-600 font-semibold">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="6"
                        class="text-center p-5">

                        Belum ada harga

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection