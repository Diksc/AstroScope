@extends('layout.dashboard')

@section('content')
<style>
    .glass-panel {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .space-input {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: white !important;
        transition: all 0.3s ease;
        color-scheme: dark; /* Membuat pop-up kalender bawaan browser menjadi mode gelap */
    }

    .space-input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: #38bdf8 !important; /* Warna biru neon untuk mode pinjam */
        box-shadow: 0 0 15px rgba(56, 189, 248, 0.3) !important;
    }

    /* Mengubah warna latar dropdown agar teks terlihat jelas */
    .space-input option {
        background-color: #0f172a;
        color: white;
    }

    .btn-cosmic-primary {
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-cosmic-primary:hover {
        background: linear-gradient(90deg, #2563eb, #7c3aed);
        box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">📦 Pengajuan Peminjaman</h2>
            <p style="color: #a78bfa;">Pilih instrumen yang ingin kamu pinjam untuk observasi.</p>
        </div>

        <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
            <form method="POST" action="{{ route('pinjam.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Instrumen / Alat</label>
                    <select name="alat_id" class="form-select space-input rounded-3 py-2" required>
                        <option value="" disabled selected>-- Pilih Alat --</option>
                        @foreach($alats as $alat)
                            <option value="{{ $alat->id }}">
                                {{ $alat->nama_alat }} (Sisa Stok: {{ $alat->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Jumlah Unit</label>
                    <input type="number" name="jumlah" class="form-control space-input rounded-3 py-2" placeholder="Masukkan jumlah alat" min="1" required autocomplete="off">
                </div>

                <div class="mb-5">
                    <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Tanggal Pengembalian (Jatuh Tempo)</label>
                    <input type="date" name="tanggal_jatuh_tempo" class="form-control space-input rounded-3 py-2" required>
                    <div class="form-text mt-2" style="color: #94a3b8; font-size: 0.8rem;">
                        * Pastikan mengembalikan alat sebelum batas tanggal ini untuk menghindari denda keterlambatan.
                    </div>
                </div>

                <div class="border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <button type="submit" class="btn btn-cosmic-primary w-100 rounded-pill py-2 fw-bold text-uppercase" style="letter-spacing: 1px;">
                        🚀 Ajukan Peminjaman
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
