@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Master Cutting Finishing
        </h1>

        <form
            action="/master-Cutting-finishing"
            method="POST"
            class="flex gap-3">

            @csrf

            <input
                type="text"
                name="nama_finishing"
                placeholder="Nama Finishing"
                required
                class="border rounded-lg px-4 py-2">

            <button
                class="bg-brand hover:bg-brand-dark text-white px-5 py-2 rounded-lg">

                + Tambah Finishing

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
                        Nama Finishing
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

                @forelse($finishings as $finishing)

                <tr>

                    <td class="border p-3 text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td class="border p-3">

                        <form
                            action="/master-Cutting-finishing/{{ $finishing->id }}"
                            method="POST"
                            class="flex gap-2">

                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="nama_finishing"
                                value="{{ $finishing->nama_finishing }}"
                                class="border rounded px-3 py-1 flex-1">

                            <button
                                class="text-brand font-semibold">

                                Update

                            </button>

                        </form>

                    </td>

                    <td class="border p-3 text-center">

                        @if($finishing->aktif)

                            <span class="text-green-600 font-semibold">
                                Aktif
                            </span>

                        @else

                            <span class="text-red-600 font-semibold">
                                Nonaktif
                            </span>

                        @endif

                    </td>

                    <td class="border p-3 text-center">

                        <div class="flex justify-center gap-3">

                            <form
                                action="/master-Cutting-finishing/{{ $finishing->id }}/toggle"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <button
                                    class="text-orange-600 font-semibold">

                                    {{ $finishing->aktif ? 'Nonaktifkan' : 'Aktifkan' }}

                                </button>

                            </form>

                            <form
                                action="/master-Cutting-finishing/{{ $finishing->id }}"
                                method="POST"
                                onsubmit="return confirm('Yakin hapus finishing ini?')">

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
                        class="border p-4 text-center text-gray-500">

                        Belum ada finishing

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

