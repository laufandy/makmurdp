@extends('tata-letak.utama')

@section('konten')

<section class="max-w-5xl mx-auto py-10 px-4">

    <div class="max-w-md mx-auto border-2 border-brand/30 rounded-3xl p-4 sm:p-6 shadow-lg">

        <div class="bg-gradient-to-r from-brand to-accent text-white rounded-2xl p-6 text-center">

            <i class="fa-solid fa-user text-5xl mb-3"></i>

            <h1 class="text-xl sm:text-2xl font-bold tracking-wide">
                MAKMURCUST
            </h1>

            <p class="text-sm opacity-90 mt-1">
                Customer Login
            </p>

        </div>

        <div class="flex mt-6 rounded-2xl overflow-hidden border-2 border-brand/30">

            <button
                type="button"
                id="btnLogin"
                class="w-1/2 bg-brand text-white py-3 text-lg sm:text-xl font-bold">

                Login

            </button>

            <button
                type="button"
                id="btnDaftar"
                class="w-1/2 bg-white text-brand py-3 text-lg sm:text-xl font-bold">

                Daftar

            </button>

        </div>

        @if(session('error'))

            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mt-6">

                {{ session('error') }}

            </div>

        @endif

        <!-- LOGIN -->

        <div id="loginForm">

            <form
    action="/customer/login"
    method="POST">

                @csrf

                <div class="border-2 border-brand/30 rounded-2xl p-6 mt-8">

                    <label
    class="block text-lg sm:text-2xl font-bold mb-2">

    Nomor HP

</label>

<input
    type="text"
    name="nomor_hp"
    required
    placeholder="08xxxxxxxxxx"
    class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

<label
    class="block text-lg sm:text-2xl font-bold mb-2">

    Password

</label>

<input
    type="password"
    name="password"
    required
    placeholder="Masukkan Password"
    class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl">
                    <button
                        type="submit"
                        class="w-full bg-brand text-white rounded-2xl p-4 mt-8 text-xl sm:text-2xl font-bold hover:bg-brand-dark transition">

                        MASUK

                    </button>

                    <p class="text-center mt-4">
                        <a
                            href="{{ route('customer.reset-password') }}"
                            class="text-brand hover:underline text-lg">

                            Lupa password?

                        </a>
                    </p>

                </div>

            </form>

        </div>

        <!-- DAFTAR -->

        <div
            id="daftarForm"
            class="hidden">

            <form
    action="/customer/register"
    method="POST">

                @csrf

                <div class="border-2 border-brand/30 rounded-2xl p-6 mt-8">

                    <label
                        class="block text-lg sm:text-2xl font-bold mb-2">

                        Nama Customer

                    </label>

                    <input
                        type="text"
                        name="nama"
                        placeholder="Nama Customer"
                        class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                    <label
                        class="block text-lg sm:text-2xl font-bold mb-2">

                        Nomor HP

                    </label>

                    <input
                        type="text"
                        name="nomor_hp"
                        placeholder="Nomor HP"
                        class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                    <label
                        class="block text-lg sm:text-2xl font-bold mb-2">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                    <label
                        class="block text-lg sm:text-2xl font-bold mb-2">

                        Password

                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                    <label
                        class="block text-lg sm:text-2xl font-bold mb-2">

                        Konfirmasi Password

                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Konfirmasi Password"
                        class="w-full border-2 border-brand/30 rounded-2xl p-3 text-base sm:text-xl mb-6">

                    <button
                        type="submit"
                        class="w-full bg-brand text-white rounded-2xl p-4 text-2xl font-bold hover:bg-brand-dark transition">

                        DAFTAR

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const btnLogin =
            document.getElementById(
                'btnLogin'
            );

        const btnDaftar =
            document.getElementById(
                'btnDaftar'
            );

        const loginForm =
            document.getElementById(
                'loginForm'
            );

        const daftarForm =
            document.getElementById(
                'daftarForm'
            );

        btnLogin.addEventListener(
            'click',
            function () {

                loginForm.classList.remove(
                    'hidden'
                );

                daftarForm.classList.add(
                    'hidden'
                );

                btnLogin.classList.add(
                    'bg-brand',
                    'text-white'
                );

                btnLogin.classList.remove(
                    'bg-white',
                    'text-brand'
                );

                btnDaftar.classList.remove(
                    'bg-brand',
                    'text-white'
                );

                btnDaftar.classList.add(
                    'bg-white',
                    'text-brand'
                );

            }
        );

        btnDaftar.addEventListener(
            'click',
            function () {

                daftarForm.classList.remove(
                    'hidden'
                );

                loginForm.classList.add(
                    'hidden'
                );

                btnDaftar.classList.add(
                    'bg-brand',
                    'text-white'
                );

                btnDaftar.classList.remove(
                    'bg-white',
                    'text-brand'
                );

                btnLogin.classList.remove(
                    'bg-brand',
                    'text-white'
                );

                btnLogin.classList.add(
                    'bg-white',
                    'text-brand'
                );

            }
        );

    }
);

</script>

@endsection