<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PeminjamanService;
use App\Models\Transaksi;
use App\Models\log_stok;
use App\Models\alat;
use Illuminate\Support\Facades\Auth;
use App\helpers\logHelper;




class TransaksiController extends Controller
{
    protected $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function store(Request $request)
    {
        try {
            $this->peminjamanService->pinjam($request);

            return redirect()->back()
                ->with('success', 'Peminjaman berhasil');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function setuju($id)
    {
        $transaksi = Transaksi::with('details.alat')->findOrFail($id);
        foreach ($transaksi->details as $detail) {
            $alat = $detail->alat;
            if ($alat->stok < $detail->jumlah) {
                return back()->with('error', 'stok tidak cukup');
            }

            $alat->decrement('stok', $detail->jumlah);
            log_stok::create([
                'alat_id' => $alat->id,
                'transaksi_id' => $transaksi->id,
                'user_id' => Auth::id(),
                'tipe' => 'keluar',
                'jumlah' => $detail->jumlah,
                'keterangan' => 'Peminjaman disetujui'
            ]);
        }
        $transaksi->update([
            'petugas_id' => Auth::id(),
            'status' => 'dipinjam'
        ]);
        logHelper::simpan('Petugas menyetujui peminjaman alat' . $alat->nama_alat);

        return back()->with('succes', 'peminjaman disetujui');
    }

    public function tolak($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'petugas_id' => Auth::id(),
            'status' => 'ditolak'
        ]);
        return back()->with('succces', 'peminjaman ditolak');
    }

    public function create()
    {
        $alats = alat::with('kategori')->get();
        return view('transaksi.create', compact('alats'));
    }
     public function index(){
        $transaksis = Transaksi::with('user')
        ->latest()
        ->get();

        return view('transaksi.index', compact('transaksis'));
     }
}
