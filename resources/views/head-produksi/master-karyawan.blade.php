@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">

            Master Karyawan

        </h1>

        <a
            href="/master-karyawan/create"
            class="bg-brand text-white px-4 py-2 rounded">

            + Tambah Karyawan

        </a>

    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead>

            <tr>

                <th class="border p-2">
                    Username
                </th>

                <th class="border p-2">
                    Email
                </th>

                <th class="border p-2">
                    WhatsApp
                </th>

                <th class="border p-2">
                    Divisi
                </th>

                <th class="border p-2">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($karyawans as $karyawan)

                <tr>

                    <td class="border p-2">
                        {{ $karyawan->username }}
                    </td>

                    <td class="border p-2">
                        {{ $karyawan->email }}
                    </td>

                    <td class="border p-2">
                        {{ $karyawan->nomor_whatsapp }}
                    </td>

                    <td class="border p-2">
                        {{ $karyawan->divisi }}
                    </td>

                    <td class="border p-2">

                        <a
                            href="/master-karyawan/{{ $karyawan->id }}/edit"
                            class="text-brand mr-3">

                            Edit

                        </a>

                        <form
                            action="/master-karyawan/{{ $karyawan->id }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="text-red-600"
                                onclick="return confirm('Hapus karyawan ini?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="5"
                        class="border p-4 text-center text-gray-500">

                        Belum ada data karyawan.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>
    </div>

</div>

@endsection
