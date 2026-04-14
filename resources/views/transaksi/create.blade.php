@extends('layout.dashboard')

@section('content')
<style>
    .glass-panel {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .alat-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px dashed rgba(255, 255, 255, 0.15);
        position: relative;
        transition: all 0.3s ease;
    }

    .alat-box:hover {
        border-color: rgba(56, 189, 248, 0.4);
        background: rgba(255, 255, 255, 0.04);
    }

    .space-input {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: white !important;
        transition: all 0.3s ease;
        color-scheme: dark;
    }

    .space-input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: #38bdf8 !important;
        box-shadow: 0 0 15px rgba(56, 189, 248, 0.3) !important;
    }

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
    <div class="col-md-8 col-lg-7">

        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">📦 Pengajuan Peminjaman</h2>
            <p style="color: #a78bfa;">Pilih instrumen yang ingin kamu pinjam untuk observasi.</p>
        </div>

        <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
            <form method="POST" action="{{ route('pinjam.store') }}">
                @csrf

                <div id="alat-container">

                    <div class="alat-box rounded-3 p-3 mb-3 alat-row">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Instrumen / Alat</label>
                                <select name="alat_id[]" class="form-select space-input rounded-3 py-2" required>
                                    <option value="" disabled selected>-- Pilih Alat --</option>
                                    @foreach($alats as $alat)
                                        <option value="{{ $alat->id }}">
                                            {{ $alat->nama_alat }} (Sisa Stok: {{ $alat->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control space-input rounded-3 py-2" placeholder="Qty" min="1" required autocomplete="off">
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger btn-remove rounded-circle" style="display: none; width: 40px; height: 40px;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mb-4 text-end">
                    <button type="button" id="btn-tambah-alat" class="btn btn-outline-info rounded-pill px-3 py-1" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Alatn Lain
                    </button>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('alat-container');
        const btnTambah = document.getElementById('btn-tambah-alat');

        // Event saat tombol 'Tambah Instrumen' di klik
        btnTambah.addEventListener('click', function () {
            // Mengambil baris alat pertama untuk dicopy
            const firstRow = container.querySelector('.alat-row');
            const newRow = firstRow.cloneNode(true);

            // Mereset nilai select dan input pada baris yang baru
            newRow.querySelector('select').value = '';
            newRow.querySelector('input').value = '';

            // Menampilkan tombol tong sampah pada baris baru
            newRow.querySelector('.btn-remove').style.display = 'inline-block';

            // Menambahkan efek animasi sederhana
            newRow.style.opacity = '0';
            container.appendChild(newRow);

            setTimeout(() => {
                newRow.style.opacity = '1';
                newRow.style.transition = 'opacity 0.3s ease';
            }, 50);
        });

        // Event listener untuk tombol hapus (tong sampah)
        container.addEventListener('click', function (e) {
            // Mengecek apakah yang diklik adalah tombol remove atau ikon di dalamnya
            const removeBtn = e.target.closest('.btn-remove');
            if (removeBtn) {
                const rowCount = container.querySelectorAll('.alat-row').length;
                // Jangan izinkan menghapus jika hanya tersisa 1 baris
                if (rowCount > 1) {
                    const rowToRemove = removeBtn.closest('.alat-row');
                    rowToRemove.style.opacity = '0';
                    setTimeout(() => {
                        rowToRemove.remove();
                    }, 300); // Sinkron dengan durasi transisi CSS
                }
            }
        });
    });
</script>
@endsection
