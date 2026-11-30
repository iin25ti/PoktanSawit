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
    /* ---------------------------- U-01 Login ---------------------------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        return $this->prosesLogin($request, User::ROLE_PENGGUNA, 'login');
    }

    /* ------------------------- A-01 Login Admin ------------------------- */

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        return $this->prosesLogin($request, User::ROLE_SUPER_ADMIN, 'admin.login');
    }

    /**
     * Validasi kredensial, peran, dan status akun sebelum masuk ke dashboard.
     */
    private function prosesLogin(Request $request, string $role, string $routeGagal)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $kredensial['email'])->first();

        if (! $user || ! Auth::validate($kredensial)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        if ($user->role !== $role) {
            $pesan = $role === User::ROLE_SUPER_ADMIN
                ? 'Akun ini bukan akun Super Admin.'
                : 'Super Admin silakan masuk melalui halaman Login Admin.';

            return back()->withErrors(['email' => $pesan])->onlyInput('email');
        }

        if ($user->status_akun === 'menunggu') {
            $kelompok = $user->kelompokTani;
            $pesan = $kelompok && $kelompok->status_verifikasi === 'ditolak'
                ? 'Pendaftaran kelompok ditolak. Alasan: '.($kelompok->alasan_penolakan ?: '-')
                : 'Akun Anda masih menunggu verifikasi Super Admin.';

            return back()->withErrors(['email' => $pesan])->onlyInput('email');
        }

        if ($user->status_akun === 'nonaktif') {
            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi Super Admin.'])->onlyInput('email');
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

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_user' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'nama_kelompok' => ['required', 'string', 'max:150'],
            'id_desa' => ['required', 'exists:desa,id_desa'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nama_ketua' => ['required', 'string', 'max:100'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1950', 'max:'.date('Y')],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama_user' => $data['nama_user'],
                'email' => $data['email'],
                'no_telepon' => $data['no_telepon'],
                'password' => $data['password'],
                'role' => User::ROLE_PENGGUNA,
                'status_akun' => 'menunggu',
            ]);

            KelompokTani::create([
                'id_user' => $user->id_user,
                'nama_kelompok' => $data['nama_kelompok'],
                'id_desa' => $data['id_desa'],
                'alamat' => $data['alamat'] ?? null,
                'nama_ketua' => $data['nama_ketua'],
                'tahun_berdiri' => $data['tahun_berdiri'] ?? null,
                'kontak' => $data['no_telepon'],
                'status_verifikasi' => 'menunggu',
            ]);

            LogAktivitas::catat('Registrasi akun & kelompok tani "'.$data['nama_kelompok'].'"', $user->id_user);
        });

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Akun Anda akan aktif setelah diverifikasi Super Admin.');
    }

    /* ------------------------------ Logout ------------------------------ */

    public function logout(Request $request)
    {
        $adalahAdmin = $request->user()->isSuperAdmin();
        LogAktivitas::catat('Logout dari sistem');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($adalahAdmin ? 'admin.login' : 'login')->with('success', 'Anda telah keluar.');
    }
}
