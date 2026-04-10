<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\helpers\logHelper;

class PeminjamanService
{
    public function pinjam($request)
    {
        return DB::transaction(function () use ($request) {

            $alat = Alat::findOrFail($request->alat_id);

            if ($alat->stok < $request->jumlah) {
                throw new \Exception('Stok alat tidak cukup');
            }

            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => now(),
                'tanggal_jatuh_tempo' => now()->addDays(3),
                'status' => 'menunggu',
                'total_denda' => 0
            ]);

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'alat_id' => $alat->id,
                'jumlah' => $request->jumlah,
                'kondisi_awal' => 'baik'

            ]);
            logHelper::simpan('Mengajukan peminjaman alat ' . $alat->nama_alat);
            return $transaksi;
        });
    }
}
