@extends('tata-letak.staff')

@section('konten')

<section class="max-w-5xl mx-auto py-10 px-4">

    <div class="max-w-md mx-auto border-2 border-brand/20 rounded-3xl p-4 sm:p-6 shadow-lg">

        <div class="bg-gradient-to-r from-brand to-accent text-white rounded-2xl p-6 text-center">

            <i class="fa-solid fa-user-shield text-5xl mb-3"></i>

            <h1 class="text-xl sm:text-2xl font-bold tracking-wide">
                Staff Login
            </h1>

            <p class="text-sm opacity-90 mt-1">
                Makmur Digital Printing
            </p>

        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mt-6">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">

            @csrf

            <div class="mt-8">

                <h2 class="text-xl sm:text-3xl font-bold mb-4">
                    Masuk Sebagai :
                </h2>

                <select
                    name="divisi"
                    required
                    class="w-full border-2 border-brand/30 rounded-2xl p-3 sm:p-4 text-base sm:text-xl">

                    <option value="">
                        -- PILIH DIVISI --
                    </option>

                    @foreach(config('divisi.daftar') as $divisi)
                        <option
                            value="{{ $divisi }}"
                            @selected(old('divisi') === $divisi)>

                            {{ $divisi }}

                        </option>
                    @endforeach

                </select>

            </div>

            <div class="border-2 border-brand/30 rounded-2xl p-6 mt-8">

                <label
                    class="block text-lg sm:text-2xl font-bold mb-2">

                    Username

                </label>

                <input
                    type="text"
                    name="username"
                    required
                    value="{{ old('username') }}"
                    placeholder="Username..."
                    class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                <label
                    class="block text-lg sm:text-2xl font-bold mb-2">

                    Masukkan Password

                </label>

                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Masukkan Password..."
                    class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl">

                <button
                    type="submit"
                    class="w-full bg-brand text-white rounded-2xl p-4 mt-8 text-xl sm:text-2xl font-bold hover:bg-brand-dark transition">

                    MASUK

                </button>

            </div>

        </form>

    </div>

</section>

@endsection
