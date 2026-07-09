@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Master Cutting Finishing Harga
        </h1>

    </div>

    <form
        action="/master-Cutting-finishing-harga"
        method="POST"
        class="grid md:grid-cols-4 gap-3 mb-6">

        @csrf

        <select
            name="cutting_finishing_id"
            class="border rounded-lg p-3"
            required>

            <option value="">
                Pilih Finishing
            </option>

            @foreach($finishings as $finishing)

                <option value="{{ $finishing->id }}">

                    {{ $finishing->nama_finishing }}

                </option>

            @endforeach

        </select>

        <input
            type="number"
            name="luas_min"
            placeholder="Luas Min (m²)"
            class="border rounded-lg p-3"
            required>

        <input
            type="number"
            name="luas_max"
            placeholder="Luas Max (m²)"
            class="border rounded-lg p-3"
            required>

        <input
            type="number"
            name="harga"
            placeholder="Harga per m² (0 = gratis)"
            class="border rounded-lg p-3"
            min="0"
            required>

        <button
            class="bg-brand hover:bg-brand-dark text-white py-3 rounded-lg md:col-span-4">

            Simpan Harga Finishing

        </button>

    </form>

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead>

                <tr class="bg-gray-100">

                    <th class="border p-3">
                        Finishing
                    </th>

                    <th class="border p-3">
                        Luas (m²)
                    </th>

                    <th class="border p-3">
                        Harga / m²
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
                        action="/master-Cutting-finishing-harga/{{ $harga->id }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <td class="border p-3">

                            <select
                                name="cutting_finishing_id"
                                class="border rounded p-2">

                                @foreach($finishings as $finishing)

                                    <option
                                        value="{{ $finishing->id }}"
                                        {{ $harga->cutting_finishing_id == $finishing->id ? 'selected' : '' }}>

                                        {{ $finishing->nama_finishing }}

                                    </option>

                                @endforeach

                            </select>

                        </td>

                        <td class="border p-3">

                            <div class="flex gap-2">

                                <input
                                    type="number"
                                    name="luas_min"
                                    value="{{ $harga->luas_min }}"
                                    class="border rounded p-1 w-20">

                                <input
                                    type="number"
                                    name="luas_max"
                                    value="{{ $harga->luas_max }}"
                                    class="border rounded p-1 w-20">

                            </div>

                        </td>

                        <td class="border p-3">

                            <input
                                type="number"
                                name="harga"
                                value="{{ $harga->harga }}"
                                min="0"
                                class="border rounded p-1 w-32">

                            @if($harga->harga == 0)

                                <span class="text-xs text-gray-500 block mt-1">
                                    Gratis
                                </span>

                            @endif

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
                                    action="/master-Cutting-finishing-harga/{{ $harga->id }}/toggle"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <button
                                        class="text-orange-600 font-semibold">

                                        {{ $harga->aktif ? 'Nonaktifkan' : 'Aktifkan' }}

                                    </button>

                                </form>

                                <form
                                    action="/master-Cutting-finishing-harga/{{ $harga->id }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin hapus harga finishing ini?')">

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
                        colspan="5"
                        class="text-center p-5">

                        Belum ada harga finishing

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

