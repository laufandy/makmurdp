@extends('tata-letak.utama')

@section('konten')

<div class="max-w-2xl mx-auto py-10 px-4">

    <h1 class="text-2xl font-bold mb-6">Edit Pesanan</h1>
    <p class="font-mono text-brand mb-4">{{ $pesanan->kode_unik }}</p>

    <form action="{{ route('pesanan.update', $pesanan->kode_unik) }}" method="POST" class="border rounded-xl p-6 space-y-4">
        @csrf
        @method('PUT')

        @foreach($pesanan->detailPesanans as $i => $item)
            <input type="hidden" name="items[{{ $i }}][id]" value="{{ $item->id }}">
            <div>
                <p class="font-semibold">{{ $item->namaTampilan() }}</p>
                <label class="text-sm text-gray-600">Keterangan</label>
                <textarea name="items[{{ $i }}][keterangan]" rows="2" class="w-full border rounded p-2">{{ $item->keterangan }}</textarea>
            </div>
        @endforeach

        <button type="submit" class="bg-brand text-white px-6 py-2 rounded-xl">Simpan</button>
    </form>

</div>

@endsection
