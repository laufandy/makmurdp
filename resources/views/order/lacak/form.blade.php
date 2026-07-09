@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-xl">

    <h1 class="text-2xl font-bold mb-2">Lacak Order</h1>
    <p class="text-gray-600 mb-6">
        Cari pesanan berdasarkan Kode Unik 10 digit.
    </p>

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <form action="{{ route('order.lacak.cari') }}" method="POST" class="border rounded-xl p-5 space-y-4">
        @csrf
        <div>
            <label class="block font-semibold mb-2">Kode Unik</label>
            <input
                type="text"
                name="kode"
                value="{{ old('kode') }}"
                required
                maxlength="10"
                class="w-full border rounded-lg p-3 font-mono uppercase tracking-widest text-center text-lg"
                placeholder="52VWHLUV5C"
                autocomplete="off">
            @error('kode')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="w-full bg-brand text-white py-3 rounded-lg font-semibold hover:bg-brand-dark transition">
            Cari Order
        </button>
    </form>

</div>

@endsection
