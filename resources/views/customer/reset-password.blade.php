@extends('tata-letak.utama')

@section('konten')

<div class="max-w-xl mx-auto py-10 px-4">

    <div class="border-2 border-brand/30 rounded-3xl p-8 shadow-lg text-center">

        <div class="bg-gradient-to-r from-brand to-accent text-white rounded-2xl p-6 mb-6">

            <i class="fa-solid fa-key text-5xl mb-3"></i>

            <h1 class="text-2xl font-bold">
                Reset Password
            </h1>

        </div>

        <p class="text-gray-700 text-lg leading-relaxed mb-8">
            Untuk reset atau lupa password hubungi admin toko di
            <strong>{{ $adminDisplay }}</strong>
        </p>

        <a
            href="{{ $waUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white rounded-2xl py-4 px-6 text-lg font-bold transition">

            <i class="fa-brands fa-whatsapp text-2xl"></i>
            Hubungi Admin via WhatsApp

        </a>

        <a
            href="{{ route('login-user') }}"
            class="inline-block mt-6 text-brand hover:underline">

            &larr; Kembali ke Login

        </a>

    </div>

</div>

@endsection
