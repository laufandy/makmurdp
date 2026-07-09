@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Monitoring Pesanan
        </h1>

    </div>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead class="bg-gray-100">

            <tr>

                <th class="border p-2">
                    Kode
                </th>

                <th class="border p-2">
                    Customer
                </th>

                <th class="border p-2">
                    Nomor HP
                </th>

                <th class="border p-2">
                    Tanggal
                </th>

                <th class="border p-2">
                    Status
                </th>

                <th class="border p-2">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($pesanans as $pesanan)

                <tr>

                    <td class="border p-2">
                        {{ $pesanan->kode_unik }}
                    </td>

                    <td class="border p-2">
                        {{ $pesanan->nama_customer }}
                    </td>

                    <td class="border p-2">
                        {{ $pesanan->nomor_hp }}
                    </td>

                    <td class="border p-2">
                        {{ $pesanan->created_at->format('d-m-Y H:i') }}
                    </td>
                    
                    <td class="border p-2">
                        {{ $pesanan->status }}
                    </td>

                    <td class="border p-2">

                        <a
                            href="/nota-pesanan/{{ $pesanan->id }}"
                            class="text-brand font-semibold">

                            Detail

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        class="border p-4 text-center">

                        Belum ada nota

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>
    </div>

</div>

@endsection