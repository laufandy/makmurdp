@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-6">Master Rekening Bank</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('rekening.store') }}" method="POST" class="border rounded-xl p-4 mb-6 grid md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="nama_bank" placeholder="Nama Bank" required class="border rounded p-2">
        <input type="text" name="nomor_rekening" placeholder="Nomor Rekening" required class="border rounded p-2">
        <input type="text" name="atas_nama" placeholder="Atas Nama" required class="border rounded p-2">
        <button type="submit" class="bg-brand text-white rounded p-2">Tambah</button>
    </form>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Bank</th>
                <th class="border p-2">No. Rekening</th>
                <th class="border p-2">Atas Nama</th>
                <th class="border p-2">Aktif</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekenings as $rek)
                <tr>
                    <td class="border p-2" colspan="5">
                        <form action="{{ route('rekening.update', $rek->id) }}" method="POST" class="grid md:grid-cols-5 gap-2 items-center">
                            @csrf @method('PUT')
                            <input type="text" name="nama_bank" value="{{ $rek->nama_bank }}" class="border rounded p-1">
                            <input type="text" name="nomor_rekening" value="{{ $rek->nomor_rekening }}" class="border rounded p-1">
                            <input type="text" name="atas_nama" value="{{ $rek->atas_nama }}" class="border rounded p-1">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="aktif" value="1" {{ $rek->aktif ? 'checked' : '' }}>
                                Aktif
                            </label>
                            <div class="flex gap-2">
                                <button type="submit" class="text-brand text-sm">Simpan</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

@endsection
