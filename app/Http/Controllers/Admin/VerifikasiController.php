<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelompokTani;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * A-04 Verifikasi Kelompok Tani: setujui atau tolak pendaftaran beserta alasan.
 */
class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'menunggu');
        $kelompok = KelompokTani::with(['desa.kecamatan', 'user'])
            ->when($status !== 'semua', fn ($q) => $q->where('status_verifikasi', $status))
            ->when($request->q, fn ($q, $v) => $q->where('nama_kelompok', 'like', "%{$v}%"))
            ->latest()
            ->paginate(10)->withQueryString();

        $jumlah = KelompokTani::select('status_verifikasi', DB::raw('count(*) as total'))
            ->groupBy('status_verifikasi')->pluck('total', 'status_verifikasi');

        return view('admin.verifikasi.index', compact('kelompok', 'status', 'jumlah'));
    }

    public function show(KelompokTani $kelompok)
    {
        $kelompok->load(['desa.kecamatan', 'user']);

        return view('admin.verifikasi.show', compact('kelompok'));
    }

    public function setujui(KelompokTani $kelompok)
    {
        DB::transaction(function () use ($kelompok) {
            $kelompok->update([
                'status_verifikasi' => 'disetujui',
                'alasan_penolakan' => null,
                'diverifikasi_pada' => now(),
            ]);
            $kelompok->user->update(['status_akun' => 'aktif']);
        });
        LogAktivitas::catat('Menyetujui kelompok tani "'.$kelompok->nama_kelompok.'"');

        return redirect()->route('admin.verifikasi.index')->with('success', 'Kelompok "'.$kelompok->nama_kelompok.'" disetujui. Akun pengurus kini aktif.');
    }

    public function tolak(Request $request, KelompokTani $kelompok)
    {
        $data = $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($kelompok, $data) {
            $kelompok->update([
                'status_verifikasi' => 'ditolak',
                'alasan_penolakan' => $data['alasan_penolakan'],
                'diverifikasi_pada' => now(),
            ]);
            $kelompok->user->update(['status_akun' => 'menunggu']);
        });
        LogAktivitas::catat('Menolak kelompok tani "'.$kelompok->nama_kelompok.'"');

        return redirect()->route('admin.verifikasi.index')->with('success', 'Pendaftaran kelompok "'.$kelompok->nama_kelompok.'" ditolak.');
    }
}
