@extends('tata-letak.utama')

@section('konten')

<div class="max-w-lg mx-auto py-12 px-4">

    <a href="/" class="text-brand hover:underline mb-4 inline-block">&larr; Kembali ke Beranda</a>

    <h1 class="text-3xl font-bold mb-2 text-center">Lacak Pesanan</h1>
    <p class="text-gray-600 text-center mb-8">
        Masukkan Kode Unik 10 digit dari nota pesanan Anda. Tidak perlu login.
    </p>

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <form action="{{ route('lacak.cari') }}" method="POST" class="border-2 border-brand/30 rounded-2xl p-6 space-y-4">
        @csrf
        <div>
            <label class="block font-semibold mb-2">Kode Unik</label>
            <input
                type="text"
                name="kode"
                value="{{ old('kode') }}"
                required
                maxlength="10"
                class="w-full border rounded-xl p-3 font-mono uppercase tracking-widest text-center text-lg"
                placeholder="52VWHLUV5C"
                autocomplete="off">
            @error('kode')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="w-full bg-brand text-white py-3 rounded-xl font-semibold hover:bg-brand-dark transition">
            Lacak Pesanan
        </button>
    </form>

</div>

@endsection
