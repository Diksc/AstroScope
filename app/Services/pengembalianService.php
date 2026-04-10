<?php

namespace App\Services;


use App\Models\Transaksi;
use App\Models\log_stok;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class pengembalianService
{

    public function kembalikan($id)
    {
        return DB::transaction(function () use ($id) {
            $transaksi = Transaksi::with('details.alat')->findOrFail($id);

            $tglbalik = Carbon::now();
            $jthtempo = Carbon::parse($transaksi->tanggal_jatuh_tempo);

            $haritelat = 0;
            $totaldenda = 0;

            if ($tglbalik->gt($jthtempo)) {
                $haritelat = $jthtempo->diffInDays($tglbalik);
            }

            foreach ($transaksi->details as $detail) {
                $alat = $detail->alat;

                //buat nambah stok
                $alat->increment('stok', $detail->jumlah);

                //ngitung denda
                $denda = $haritelat * $alat->tarif_denda_per_hari * $detail->jumlah;

                $totaldenda += $denda;

                //nyimpen denda per alat
                $detail->update([
                    'kondisi_kembali' => 'baik',
                    'denda' => $denda
                ]);

                //log stok masuk
                log_stok::create([
                    'alat_id' => $alat->id,
                    'transaksi_id' => $transaksi->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'masuk',
                    'jumlah' => $detail->jumlah,
                    'keterangan' => 'Pengembalian alat'
                ]);
            }

            //update transaksi

            $transaksi->update([
                'tanggal_kembali' => $tglbalik,
                'status' => 'selesai',
                'total_denda' => $totaldenda
            ]);
            return $transaksi;
        });
    }
}
