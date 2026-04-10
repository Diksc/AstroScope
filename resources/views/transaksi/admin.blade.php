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
    }

    .space-input::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }

    .space-input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: #3b82f6 !important; /* Warna biru untuk mode transaksi */
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.3) !important;
    }

    .space-input option {
        background-color: #0f172a;
        color: white;
    }

    .section-title {
        color: #93c5fd;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        border-bottom: 2px solid rgba(147, 197, 253, 0.2);
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .btn-cosmic-action {
        background: linear-gradient(90deg, #2563eb, #3b82f6);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-cosmic-action:hover {
        background: linear-gradient(90deg, #1d4ed8, #2563eb);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="row justify-content-center mb-5">
    <div class="col-lg-10">

        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">🚀 Peminjaman Express (Admin)</h2>
            <p style="color: #94a3b8;">Daftarkan kru baru sekaligus catat log peminjaman dalam satu langkah cepat.</p>
        </div>

        <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
            <form method="POST" action="{{ route('admin.pinjam.store') }}">
                @csrf

                <h4 class="section-title fw-bold mt-2">👤 1. Registrasi Kru Baru</h4>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control space-input rounded-3 py-2" placeholder="Masukkan nama peminjam" required autocomplete="off">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold">Kelas / Divisi</label>
                        <input type="text" name="kelas" class="form-control space-input rounded-3 py-2" placeholder="Contoh: X RPL 2" required autocomplete="off">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold">Username <small class="text-muted fw-normal">(Untuk login user nanti)</small></label>
                        <input type="text" name="username" class="form-control space-input rounded-3 py-2" placeholder="Buat username unik" required autocomplete="off">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold">Password Default</label>
                        <input type="text" name="password" class="form-control space-input rounded-3 py-2" value="123456" readonly>
                        <small class="text-warning mt-1" style="font-size: 0.8rem;">*Password otomatis diset '123456'. User dapat mengubahnya nanti.</small>
                    </div>
                </div>

                <h4 class="section-title fw-bold mt-4">📦 2. Detail Peminjaman</h4>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold">Item / Barang yang Dipinjam</label>
                        <input type="text" name="nama_barang" class="form-control space-input rounded-3 py-2" placeholder="Masukkan nama barang/buku" required>
                    </div>

                    <div class="col-md-3 mb-4">
                        <label class="form-label text-light fw-bold">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control space-input rounded-3 py-2" min="1" value="1" required>
                    </div>

                    <div class="col-md-3 mb-4">
                        <label class="form-label text-light fw-bold">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control space-input rounded-3 py-2" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-light fw-bold">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control space-input rounded-3" rows="3" placeholder="Kondisi barang saat dipinjam, atau keterangan lainnya..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 text-light">
                        Reset
                    </button>
                    <button type="submit" class="btn btn-cosmic-action rounded-pill px-5 fw-bold">
                        ⚡ Proses Registrasi & Pinjam
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
