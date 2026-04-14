<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\alat;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;

class DashboardController extends Controller
{
  public function index()
{
    $user = Auth::user();


    if ($user->role == 'admin') {
        $data = [
            'jumlah_alat' => Alat::count(),
            'dipinjam' => Transaksi::where('status', 'dipinjam')->count(),

            'terlambat' => Transaksi::whereDate('tanggal_jatuh_tempo', '<', now())
                                ->whereNull('tanggal_kembali')
                                ->count(),
            'stok_rendah' => Alat::where('stok', '<=', 3)->count(),
        ];
 $logs = LogAktivitas::with('user')
    ->latest()
    ->take(5)
    ->get();
        return view('Dashboard.admin', compact('data', 'logs'));
    }

    if ($user->role == 'petugas') {
        $data = [
            'menunggu' => Transaksi::where('status', 'menunggu')->count(),
            'dipinjam' => Transaksi::where('status', 'dipinjam')->count(),
            'selesai' => Transaksi::where('status', 'selesai')->count(),
            'terlambat' => Transaksi::whereDate('tanggal_jatuh_tempo', '<', now())
                                ->whereNull('tanggal_kembali')
                                ->count(),
        ];

        return view('Dashboard.petugas', compact('data'));
    }
  if ($user->role == 'user') {
    $data = [
        'alat_tersedia' => Alat::count(),
        'pinjaman_saya' => Transaksi::where('user_id', $user->id)->count(),
        'aktif' => Transaksi::where('user_id', $user->id)
                    ->whereIn('status', ['dipinjam', 'menunggu'])
                    ->count(),
        'denda_saya' => Transaksi::where('user_id', $user->id)->sum('total_denda')


    ];
$riwayats = Transaksi::where('user_id', $user->id)
->latest()
->take(5)
->get();

    return view('Dashboard.user', compact('data', 'riwayats'));
}
}

public function nginjem() {
    $data['jumlah_alat'] = Alat::count();
    $data['dipinjam'] = Transaksi::where('status', 'dipinjam')->count();
    $nginjem = User::whereHas('peminjamans', function($q) {
        $q->where('status', 'Dipinjam')->where('tanggal_kembali', '<', now());
    })->with('peminjamans.alat')->get();

    return view('admin.dashboard', compact('data', 'nginjem'));
}
}
