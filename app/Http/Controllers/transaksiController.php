<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PeminjamanService;
use App\Models\Transaksi;
use App\Models\log_stok;
use App\Models\alat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Tambahan wajib untuk transaksi database
use App\helpers\logHelper;

class TransaksiController extends Controller
{
    protected $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    // Menampilkan halaman form peminjaman
    public function create()
    {
        $alats = alat::with('kategori')->get();
        return view('transaksi.create', compact('alats'));
    }

    // Menyimpan data peminjaman baru
    public function store(Request $request)
    {
        try {
            $this->peminjamanService->pinjam($request);

            return redirect()->back()
                ->with('success', 'Pengajuan Peminjaman berhasil');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    // Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'details.alat'])
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksis'));
    }

    // Menyetujui peminjaman
    public function setuju($id)
    {
        $transaksi = Transaksi::with('details.alat')->findOrFail($id);

        foreach ($transaksi->details as $detail) {
            $alat = $detail->alat;

            if ($alat->stok < $detail->jumlah) {
                return back()->with('error', "Stok alat {$alat->nama_alat} tidak cukup!");
            }

            // Kurangi stok alat
            $alat->decrement('stok', $detail->jumlah);

            // Catat log stok
            log_stok::create([
                'alat_id'      => $alat->id,
                'transaksi_id' => $transaksi->id,
                'user_id'      => Auth::id(),
                'tipe'         => 'keluar',
                'jumlah'       => $detail->jumlah,
                'keterangan'   => 'Peminjaman disetujui'
            ]);
        }

        $transaksi->update([
            'petugas_id' => Auth::id(),
            'status'     => 'dipinjam'
        ]);

        logHelper::simpan('Petugas menyetujui peminjaman ID: ' . $transaksi->id);

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Menolak peminjaman
    public function tolak($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'petugas_id' => Auth::id(),
            'status'     => 'ditolak'
        ]);

        return back()->with('success', 'Peminjaman ditolak');
    }

    // Menampilkan daftar yang sedang dipinjam
    public function dipinjam()
    {
        $transaksis = Transaksi::with(['user', 'details.alat'])
            ->where('status', 'dipinjam')
            ->latest()
            ->paginate(15);

        $title = "🚀 Unit Sedang Dipinjam";
        $deskripsi = "Daftar aset yang sedang aktif dipinjam.";

        return view('transaksi.transaksi_list', compact('transaksis', 'title', 'deskripsi'));
    }

    // Menampilkan daftar yang terlambat
    public function terlambat()
    {
        $transaksis = Transaksi::with(['user', 'details.alat'])
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', now()->toDateString())
            ->latest()
            ->paginate(15);

        $title = "⚠️ Melebihi Batas Waktu";
        $deskripsi = "Peringatan: Daftar peminjaman yang melewati batas waktu.";

        return view('transaksi.transaksi_list', compact('transaksis', 'title', 'deskripsi'));
    }

    // ==========================================
    // FUNGSI BARU: PROSES PENGEMBALIAN & DENDA
    // ==========================================
    public function terimaPengembalian(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $transaksi = Transaksi::with('details.alat')->findOrFail($id);
            $total_denda = 0;
            $catatan_denda = [];

            // 1. CEK DENDA KETERLAMBATAN
            $tgl_kembali = now()->startOfDay();
            $tgl_jatuh_tempo = \Carbon\Carbon::parse($transaksi->tanggal_jatuh_tempo)->startOfDay();

            if ($tgl_kembali->gt($tgl_jatuh_tempo)) {
                $hari_telat = $tgl_kembali->diffInDays($tgl_jatuh_tempo);

                // Cek apakah ada tarif_denda_per_hari di alat pertama, jika tidak gunakan default 15000
                $tarif_telat_default = 15000;
                $denda_telat = $hari_telat * $tarif_telat_default;

                $total_denda += $denda_telat;
                $catatan_denda[] = "Terlambat $hari_telat hari (Rp " . number_format($denda_telat, 0, ',', '.') . ")";
            }

            // 2. CEK KONDISI ALAT & KEMBALIKAN STOK
            foreach ($transaksi->details as $detail) {
                // Ambil kondisi yang dipilih petugas dari modal
                $kondisi_akhir = $request->kondisi[$detail->id];
                $alat = $detail->alat;

                // Update record detail transaksi
                $detail->update(['kondisi_akhir' => $kondisi_akhir]);

                // Hitung Denda Kerusakan berdasarkan master data alat
                if ($kondisi_akhir == 'rusak_berat') {
                    $denda_rusak = $alat->biaya_rusak * $detail->jumlah;
                    $total_denda += $denda_rusak;
                    $catatan_denda[] = "{$alat->nama_alat} Rusak Berat/Hilang (Rp " . number_format($denda_rusak, 0, ',', '.') . ")";
                } elseif ($kondisi_akhir == 'rusak_ringan') {
                    // Denda ringan diasumsikan 50% dari biaya_rusak maksimal
                    $denda_rusak = ($alat->biaya_rusak / 2) * $detail->jumlah;
                    $total_denda += $denda_rusak;
                    $catatan_denda[] = "{$alat->nama_alat} Rusak Ringan (Rp " . number_format($denda_rusak, 0, ',', '.') . ")";
                }

                // Kembalikan Stok Alat
                $alat->increment('stok', $detail->jumlah);

                // Catat log stok masuk kembali
                log_stok::create([
                    'alat_id'      => $alat->id,
                    'transaksi_id' => $transaksi->id,
                    'user_id'      => Auth::id(),
                    'tipe'         => 'masuk',
                    'jumlah'       => $detail->jumlah,
                    'keterangan'   => 'Pengembalian instrumen (' . $kondisi_akhir . ')'
                ]);
            }

            // 3. UPDATE TRANSAKSI UTAMA
            $transaksi->update([
                'status' => 'selesai',
                'total_denda' => $total_denda
                // Catatan: Jika ada kolom 'tanggal_kembali' asli, tambahkan: 'tanggal_kembali' => now()
            ]);

            // 4. Catat ke Log Sistem
            $pesan_log = 'Menerima pengembalian ID: #' . $transaksi->id;
            if ($total_denda > 0) {
                $pesan_log .= ' dengan denda Rp ' . number_format($total_denda, 0, ',', '.');
            }
            logHelper::simpan($pesan_log);

            DB::commit();

            $pesan_sukses = 'Instrumen berhasil dikembalikan!';
            if (count($catatan_denda) > 0) {
                $pesan_sukses .= ' Catatan Denda: ' . implode(', ', $catatan_denda);
            }

            return back()->with('success', $pesan_sukses);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
