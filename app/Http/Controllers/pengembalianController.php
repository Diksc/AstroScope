<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Services\pengembalianService;
use App\Models\Transaksi;

class pengembalianController extends Controller
{
    protected $pengembalianService;
    public function __construct(pengembalianService $pengembalianService)
    {
        $this->pengembalianService = $pengembalianService;
    }
    public function store($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status' => 'mengajukan_pengembalian'
        ]);
        return redirect()->back()
            ->with('success', 'pengembalian diajukan, menunggu persetujuan petugas');
    }
    public function persetujuanPengembalian($id)
    {
         $transaksi = Transaksi::with('details.alat')->findOrFail($id);

    foreach ($transaksi->details as $detail) {
        $alat = $detail->alat;
        $alat->stok += $detail->jumlah;
        $alat->save();
    }

    $denda = 0;

    if (now()->gt($transaksi->tanggal_jatuh_tempo)) {
        $hari = now()->diffInDays($transaksi->tanggal_jatuh_tempo);

        foreach ($transaksi->details as $detail) {
            $denda += $hari * $detail->alat->tarif_denda_per_hari;
        }
    }

    $transaksi->update([
        'status' => 'selesai',
        'tanggal_kembali' => now(),
        'total_denda' => $denda
    ]);

    return redirect()->back()
        ->with('success', 'Pengembalian berhasil disetujui. Denda: Rp'  . $transaksi->total_denda);

    }
}
