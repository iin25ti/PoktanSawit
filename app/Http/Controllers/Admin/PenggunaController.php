<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * A-03 Kelola Pengguna: aktif/nonaktif akun, atur peran, reset kata sandi.
 */
class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only('q', 'role', 'status_akun');
        $users = User::with('kelompokTani')
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('nama_user', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))
            ->when($filter['role'] ?? null, fn ($q, $v) => $q->where('role', $v))
            ->when($filter['status_akun'] ?? null, fn ($q, $v) => $q->where('status_akun', $v))
            ->orderBy('role', 'desc')->orderBy('nama_user')
            ->paginate(10)->withQueryString();

        return view('admin.pengguna.index', compact('users', 'filter'));
    }

    public function create()
    {
        return view('admin.pengguna.form', ['user' => new User(['role' => User::ROLE_SUPER_ADMIN, 'status_akun' => 'aktif'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $user = User::create($data);
        LogAktivitas::catat('Menambah pengguna "'.$user->email.'" ('.$user->role.')');

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);
        if ($user->is(auth()->user())) {
            // Cegah admin menurunkan peran / menonaktifkan dirinya sendiri
            $data['role'] = $user->role;
            $data['status_akun'] = 'aktif';
        }
        $user->update($data);
        LogAktivitas::catat('Mengubah data pengguna "'.$user->email.'"');

        return redirect()->route('admin.pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $email = $user->email;
        $user->delete();
        LogAktivitas::catat('Menghapus pengguna "'.$email.'"');

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }
        if ($user->role === User::ROLE_PENGGUNA && $user->kelompokTani?->status_verifikasi !== 'disetujui') {
            return back()->with('error', 'Kelompok tani pengguna ini belum disetujui. Gunakan menu Verifikasi Poktan.');
        }

        $user->update(['status_akun' => $user->status_akun === 'aktif' ? 'nonaktif' : 'aktif']);
        LogAktivitas::catat(($user->status_akun === 'aktif' ? 'Mengaktifkan' : 'Menonaktifkan').' akun "'.$user->email.'"');

        return back()->with('success', 'Status akun diubah menjadi '.$user->status_akun.'.');
    }

    public function resetPassword(User $user)
    {
        $baru = Str::password(10, symbols: false);
        $user->update(['password' => $baru]);
        LogAktivitas::catat('Mengatur ulang kata sandi "'.$user->email.'"');

        return back()->with('success', "Kata sandi baru untuk {$user->email}: {$baru} — sampaikan kepada pengguna dan minta segera diganti.");
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'nama_user' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id_user, 'id_user')],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in([User::ROLE_PENGGUNA, User::ROLE_SUPER_ADMIN])],
            'status_akun' => ['required', Rule::in(['menunggu', 'aktif', 'nonaktif'])],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
