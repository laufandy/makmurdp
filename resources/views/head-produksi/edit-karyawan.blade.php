@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">

        Edit Karyawan

    </h1>

    <form
        action="/master-karyawan/{{ $karyawan->id }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block font-medium mb-1">

                Username

            </label>

            <input
                type="text"
                name="username"
                value="{{ old('username', $karyawan->username) }}"
                class="w-full border p-2 rounded @error('username') border-red-500 @enderror"
                required>

            @error('username')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="mb-4">

            <label class="block font-medium mb-1">

                Email

            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $karyawan->email) }}"
                class="w-full border p-2 rounded @error('email') border-red-500 @enderror"
                required>

            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="mb-4">

            <label class="block font-medium mb-1">

                Nomor WhatsApp

            </label>

            <input
                type="text"
                name="nomor_whatsapp"
                value="{{ old('nomor_whatsapp', $karyawan->nomor_whatsapp) }}"
                placeholder="62xxxxxxxxxx"
                class="w-full border p-2 rounded @error('nomor_whatsapp') border-red-500 @enderror"
                required>

            @error('nomor_whatsapp')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="mb-4">

            <label class="block font-medium mb-1">

                Divisi

            </label>

            <select
                name="divisi"
                class="w-full border p-2 rounded @error('divisi') border-red-500 @enderror"
                required>

                <option value="">
                    -- Pilih Divisi --
                </option>

                @foreach($divisiList as $divisi)
                    <option
                        value="{{ $divisi }}"
                        @selected(old('divisi', $karyawan->divisi) === $divisi)>

                        {{ $divisi }}

                    </option>
                @endforeach

            </select>

            @error('divisi')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="mb-4">

            <label class="block font-medium mb-1">

                Password Baru (kosongkan jika tidak diubah)

            </label>

            <input
                type="password"
                name="password"
                class="w-full border p-2 rounded @error('password') border-red-500 @enderror">

            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-brand text-white px-4 py-2 rounded">

                Update Karyawan

            </button>

            <a
                href="/master-karyawan"
                class="border px-4 py-2 rounded">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection
