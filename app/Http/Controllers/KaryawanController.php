<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = User::orderBy('username')->get();

        return view(
            'head-produksi.master-karyawan',
            compact('karyawans')
        );
    }

    public function create()
    {
        $divisiList = config('divisi.daftar');

        return view(
            'head-produksi.tambah-karyawan',
            compact('divisiList')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        User::create([
            'name' => $validated['username'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nomor_whatsapp' => $validated['nomor_whatsapp'],
            'divisi' => $validated['divisi'],
            'password' => $validated['password'],
        ]);

        return redirect('/master-karyawan');
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        $divisiList = config('divisi.daftar');

        return view(
            'head-produksi.edit-karyawan',
            compact('karyawan', 'divisiList')
        );
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $validated = $request->validate($this->rules($id));

        $data = [
            'name' => $validated['username'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nomor_whatsapp' => $validated['nomor_whatsapp'],
            'divisi' => $validated['divisi'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $karyawan->update($data);

        return redirect('/master-karyawan');
    }

    public function destroy($id)
    {
        if ((int) Auth::id() === (int) $id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang login.');
        }

        User::destroy($id);

        return redirect('/master-karyawan');
    }

    private function rules(?int $id = null): array
    {
        $uniqueUsername = Rule::unique('users', 'username');
        $uniqueEmail = Rule::unique('users', 'email');
        $uniqueWhatsapp = Rule::unique('users', 'nomor_whatsapp');

        if ($id) {
            $uniqueUsername = $uniqueUsername->ignore($id);
            $uniqueEmail = $uniqueEmail->ignore($id);
            $uniqueWhatsapp = $uniqueWhatsapp->ignore($id);
        }

        return [
            'username' => ['required', 'alpha_dash', $uniqueUsername],
            'email' => ['required', 'email', $uniqueEmail],
            'nomor_whatsapp' => ['required', 'regex:/^62\d{8,15}$/', $uniqueWhatsapp],
            'divisi' => ['required', Rule::in(config('divisi.daftar'))],
            'password' => $id
                ? ['nullable', 'min:6']
                : ['required', 'min:6'],
        ];
    }
}
