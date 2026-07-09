<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LoginController extends Controller
{
    public function proses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'divisi' => ['required', Rule::in(config('divisi.daftar'))],
        ]);

        $user = \App\Models\User::where('username', $request->username)
            ->where('divisi', $request->divisi)
            ->first();

        if (! $user) {
            return back()->with('error', 'Divisi atau ID tidak ditemukan');
        }

        if (Auth::attempt([
            'email' => $user->email,
            'password' => $request->password,
        ])) {
            $redirect = config('produksi.redirect_login.'.$user->divisi, '/head-produksi');

            return redirect($redirect);
        }

        return back()->with('error', 'Password salah');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
