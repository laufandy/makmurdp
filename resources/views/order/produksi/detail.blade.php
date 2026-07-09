@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Produksi — {{ $divisi }}</h1>
    <p class="font-mono text-brand mb-6">{{ $pesanan->kode_unik }}</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <p class="mb-4"><b>Folder Cetak:</b> {{ $pesanan->folder_cetak ?? '-' }}</p>

    @php
        $opsiStatus = config('produksi.status_produksi_opsi.'.$divisi)
            ?? ['Proses Produksi', 'Selesai Produksi', 'Selesai Finishing'];
    @endphp

    @if($divisi === 'Banner')
        <p class="text-sm text-gray-600 mb-4">
            Setelah cetak selesai, pilih <strong>Selesai Produksi</strong> — item dengan finishing akan otomatis diteruskan ke Finishing Banner.
        </p>
    @endif

    <div class="space-y-4 mb-6">
        @foreach($pesanan->detailPesanans as $item)
            @if($item->divisi_tugas === $divisi)
                <div class="border rounded-xl p-4 {{ $item->selesai() ? 'bg-green-50' : ($item->dalam_maintenance ? 'bg-red-50 border-red-200' : '') }}">
                    <p class="font-bold">{{ $item->namaTampilan() }}</p>
                    <p class="text-sm text-gray-600">Status: {{ $item->status_produksi }}</p>

                    @if($item->dalam_maintenance)
                        <p class="text-sm text-red-600 font-medium mt-2">
                            <i class="fa-solid fa-wrench mr-1"></i> Sedang maintenance — hubungi Head Produksi
                        </p>
                        @if($item->keterangan_maintenance)
                            <p class="text-xs text-red-700 mt-1">{{ $item->keterangan_maintenance }}</p>
                        @endif
                    @endif

                    @if($item->lampirans->count())
                        <div class="flex gap-2 my-2">
                            @foreach($item->lampirans as $lampiran)
                                @include('komponen._thumbnail-lampiran', [
                                    'lampiran' => $lampiran,
                                    'sizeClass' => 'w-16 h-16',
                                ])
                            @endforeach
                        </div>
                    @endif

                    @if(!$item->selesai() && !$item->dalam_maintenance)
                        <form action="{{ route('order.produksi.item', [$pesanan->id, $item->id]) }}" method="POST" class="mt-3 space-y-2">
                            @csrf
                            <select name="status_produksi" class="border rounded p-2 text-sm">
                                @foreach($opsiStatus as $status)
                                    <option value="{{ $status }}" {{ $item->status_produksi === $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            <textarea name="keterangan_produksi" rows="2" placeholder="Keterangan produksi (internal)" class="w-full border rounded p-2 text-sm">{{ $item->keterangan_produksi }}</textarea>
                            <button type="submit" class="bg-brand text-white px-3 py-1 rounded text-sm">Update Item</button>
                        </form>
                    @endif
                </div>
            @endif
        @endforeach
    </div>

    @include('order._timeline', ['histories' => $pesanan->statusHistories])
</div>

@endsection
