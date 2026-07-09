@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">

        Edit Slider Beranda

    </h1>

    <form
        action="/master-slider-banner/{{ $slider->id }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label>

                Judul

            </label>

            <input
                type="text"
                name="judul"
                value="{{ $slider->judul }}"
                class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>

                Gambar Baru

            </label>

            <input
                type="file"
                name="gambar"
                class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>

                Urutan

            </label>

            <input
                type="number"
                name="urutan"
                value="{{ $slider->urutan }}"
                class="w-full border p-2 rounded">

        </div>

        <button
            class="bg-brand text-white px-4 py-2 rounded">

            Update

        </button>

    </form>

</div>

@endsection
