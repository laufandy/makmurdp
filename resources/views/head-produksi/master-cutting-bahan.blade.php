@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Master Cutting Bahan
        </h1>

        <button
            onclick="document.getElementById('formTambah').classList.toggle('hidden')"
            class="bg-brand hover:bg-brand-dark text-white px-5 py-2 rounded-lg">

            + Tambah Bahan

        </button>

    </div>

    <div
        id="formTambah"
        class="hidden mb-6 border rounded-xl p-4 bg-gray-50">

        <form
            action="/master-Cutting-bahan"
            method="POST"
            class="flex gap-3">

            @csrf

            <input
                type="text"
                name="nama_bahan"
                placeholder="Nama bahan"
                required
                class="border rounded-lg px-4 py-2 flex-1">

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead>

                <tr class="bg-gray-100">

                    <th class="border p-3">
                        No
                    </th>

                    <th class="border p-3">
                        Nama Bahan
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

                @forelse($bahans as $bahan)

                <tr>

                    <td class="border p-3 text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td class="border p-3">

                        <form
                            action="/master-Cutting-bahan/{{ $bahan->id }}"
                            method="POST"
                            class="flex gap-2">

                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="nama_bahan"
                                value="{{ $bahan->nama_bahan }}"
                                class="border rounded px-3 py-1 flex-1">

                            <button
                                class="text-brand font-semibold">

                                Update

                            </button>

                        </form>

                    </td>

                    <td class="border p-3 text-center">

                        @if($bahan->aktif)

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

                        <div class="flex justify-center gap-4">

                            <form
                                action="/master-Cutting-bahan/{{ $bahan->id }}/toggle"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <button
                                    class="text-orange-600 font-semibold">

                                    {{ $bahan->aktif ? 'Nonaktifkan' : 'Aktifkan' }}

                                </button>

                            </form>

                            <form
                                action="/master-Cutting-bahan/{{ $bahan->id }}"
                                method="POST"
                                onsubmit="return confirm('Yakin hapus bahan ini?')">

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
                        colspan="4"
                        class="text-center p-5">

                        Belum ada bahan

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

