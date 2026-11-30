<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\KelompokTani;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /* --------------------- U-01 / A-01 Login (satu pintu) --------------------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Login untuk semua peran. Setelah kredensial dan status akun valid,
     * pengguna diarahkan ke dashboard sesuai perannya (Pengguna / Super Admin).
     */
    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $kredensial['email'])->first();

        if (! $user || ! Auth::validate($kredensial)) {
            return back()->withErrors(['login' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        if ($user->status_akun === 'menunggu') {
            $kelompok = $user->kelompokTani;
            $pesan = $kelompok && $kelompok->status_verifikasi === 'ditolak'
                ? 'Pendaftaran kelompok Anda ditolak. Alasan: '.($kelompok->alasan_penolakan ?: '-')
                : 'Akun Anda sudah terdaftar dan sedang menunggu verifikasi Super Admin. Silakan coba lagi nanti.';

            return back()->withErrors(['login' => $pesan])->onlyInput('email');
        }

        if ($user->status_akun === 'nonaktif') {
            return back()->withErrors(['login' => 'Akun Anda dinonaktifkan. Hubungi Super Admin.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        LogAktivitas::catat('Login ke sistem');

        return redirect()->intended(route('dashboard'));
    }

    /* -------------------------- U-01 Registrasi -------------------------- */

    public function showRegister()
    {
        $desa = Desa::with('kecamatan')->get()->sortBy(fn ($d) => $d->kecamatan->nama_kecamatan.$d->nama_desa);

        return view('auth.register', compact('desa'));
    }

    /**
     * Registrasi dibuat singkat: data akun + nama kelompok + desa.
     * Data kelompok lainnya (alamat, tahun berdiri, kontak) dilengkapi di menu Profil Kelompok.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_user' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'nama_kelompok' => ['required', 'string', 'max:150'],
            'id_desa' => ['required', 'exists:desa,id_desa'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama_user' => $data['nama_user'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_PENGGUNA,
                'status_akun' => 'menunggu',
            ]);

            KelompokTani::create([
                'id_user' => $user->id_user,
                'nama_kelompok' => $data['nama_kelompok'],
                'id_desa' => $data['id_desa'],
                'nama_ketua' => $data['nama_user'],
                'status_verifikasi' => 'menunggu',
            ]);

            LogAktivitas::catat('Registrasi akun & kelompok tani "'.$data['nama_kelompok'].'"', $user->id_user);
        });

        return redirect()->route('login')->with('success',
            'Pendaftaran berhasil! Akun Anda akan aktif setelah diverifikasi Super Admin.');
    }

    /* ------------------------------ Logout ------------------------------ */

    public function logout(Request $request)
    {
        LogAktivitas::catat('Logout dari sistem');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
