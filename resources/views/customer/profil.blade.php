@extends('tata-letak.utama')

@section('konten')

<div class="max-w-4xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">

        Profil Saya

    </h1>

    <div class="border rounded-2xl p-6">

        <p class="mb-3">

            <b>Nama :</b>
            {{ session('customer_nama') }}

        </p>

        <p class="mb-3">

            <b>Nomor HP :</b>
            {{ session('customer_hp') }}

        </p>

        <p>

            <b>Email :</b>
            {{ session('customer_email') }}

        </p>

    </div>

</div>

@endsection