<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * U-09 Kelola Akun: ubah data diri dan kata sandi.
 */
class AkunController extends Controller
{
    public function edit(Request $request)
    {
        return view('akun.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'nama_user' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($data);
        LogAktivitas::catat('Memperbarui data akun');

        return back()->with('success', 'Data akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);
        LogAktivitas::catat('Mengubah kata sandi');

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}
