@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Slider Beranda
        </h1>

        <a
            href="/master-slider-banner/create"
            class="bg-brand text-white px-4 py-2 rounded">

            + Tambah Slider

        </a>

    </div>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border">

        <thead>

            <tr>

                <th class="border p-2">
                    Gambar
                </th>

                <th class="border p-2">
                    Judul
                </th>

                <th class="border p-2">
                    Status
                </th>

                <th class="border p-2">
                    Urutan
                </th>

                <th class="border p-2">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($sliders as $slider)

                <tr>

                    <td class="border p-2 text-center">

                        <img
                            src="{{ asset('storage/' . $slider->gambar) }}"
                            class="h-20 mx-auto rounded">

                    </td>

                    <td class="border p-2">

                        {{ $slider->judul }}

                    </td>

                    <td class="border p-2">

                        {{ $slider->aktif ? 'Aktif' : 'Nonaktif' }}

                    </td>

                    <td class="border p-2">

                        {{ $slider->urutan }}

                    </td>

                    <td class="border p-2">

                    <a
                        href="/master-slider-banner/{{ $slider->id }}/edit"
                        class="text-brand">

                        Edit

                    </a>

                    |

                    <form
                        action="/master-slider-banner/{{ $slider->id }}"
                        method="POST"
                        class="inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Hapus slider?')"
                            class="text-red-600">

                            Hapus

                        </button>

                    </form>

                </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="5"
                        class="border p-4 text-center">

                        Belum ada slider

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>
    </div>

</div>

@endsection
