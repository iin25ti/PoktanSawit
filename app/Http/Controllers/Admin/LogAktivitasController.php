<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

/**
 * A-08 Log Aktivitas untuk keperluan audit.
 */
class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only('q', 'dari', 'sampai', 'role');
        $log = LogAktivitas::with('user')
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('aktivitas', 'like', "%{$v}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama_user', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%"))))
            ->when($filter['role'] ?? null, fn ($q, $v) => $q->whereHas('user', fn ($u) => $u->where('role', $v)))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('waktu', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('waktu', '<=', $v))
            ->orderByDesc('waktu')->orderByDesc('id_log')
            ->paginate(20)->withQueryString();

        return view('admin.log', compact('log', 'filter'));
    }
}
