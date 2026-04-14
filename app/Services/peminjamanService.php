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

            // 1. Buat Transaksi Induk terlebih dahulu (Hanya dibuat 1 kali)
            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => now(),
                'tanggal_jatuh_tempo' => now()->addDays(3),
                'status' => 'menunggu',
                'total_denda' => 0
            ]);

            // Array untuk menyimpan nama alat (untuk keperluan Log Activity nanti)
            $namaAlatYangDipinjam = [];

            // 2. Lakukan Looping untuk setiap alat yang dipilih di form
            // Pastikan menggunakan $request->alat_id yang berupa array
            foreach ($request->alat_id as $index => $alat_id) {

                // Ambil jumlah yang sesuai dengan urutan input alat
                $jumlah_pinjam = $request->jumlah[$index];

                // Cek data alat
                $alat = Alat::findOrFail($alat_id);

                // Cek stok masing-masing alat
                if ($alat->stok < $jumlah_pinjam) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak cukup! (Tersedia: {$alat->stok})");
                }

                // 3. Simpan ke Detail Transaksi
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'alat_id'      => $alat->id,
                    'jumlah'       => $jumlah_pinjam,
                    'kondisi_awal' => 'baik'
                ]);

                // Kumpulkan nama alat untuk log
                $namaAlatYangDipinjam[] = $alat->nama_alat;
            }

            // 4. Catat Log Aktivitas
            // Menggabungkan array nama alat menjadi string (contoh: "Teleskop, Binokular")
            $list_alat = implode(', ', $namaAlatYangDipinjam);
            logHelper::simpan('Mengajukan peminjaman alat: ' . $list_alat);

            return $transaksi;
        });
    }
}
