@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-2xl mx-auto">

    <a href="{{ route('order.admin.buat-pesanan.index') }}" class="text-brand hover:underline mb-4 inline-block text-sm">← Kembali ke katalog</a>

    <h1 class="text-2xl font-bold mb-6">{{ $judul }}</h1>

    <div class="border rounded-2xl p-6">

        <form
            id="formCustom"
            action="{{ route('order.admin.buat-pesanan.custom.simpan', $jenis) }}"
            method="POST"
            enctype="multipart/form-data"
            data-jenis="{{ $jenis }}">
            @csrf

            @if($jenis === 'a3')
                @include('pesan._form-a3')
            @elseif($jenis === 'cutting')
                @include('pesan._form-cutting')
            @else
                @include('pesan._form-luas')
            @endif

            <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                <p class="text-lg font-semibold">
                    Total Harga:
                    <span id="totalHarga" class="text-brand">Rp 0</span>
                </p>
            </div>

            <div class="mt-4">
                <label class="block font-semibold mb-2">Keterangan</label>
                <textarea
                    name="keterangan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            @include('pesan._form-lampiran')

            <button
                type="submit"
                class="w-full mt-6 bg-brand text-white py-3 rounded-xl font-semibold hover:bg-brand-dark transition">
                Simpan ke Keranjang
            </button>
        </form>

    </div>

</div>

@include('pesan._form-script')

@endsection
