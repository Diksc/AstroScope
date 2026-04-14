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
            border-color: #10b981 !important;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3) !important;
        }

        .space-input option {
            background-color: #0f172a;
            color: white;
        }

        .btn-cosmic-success {
            background: linear-gradient(90deg, #059669, #10b981);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-cosmic-success:hover {
            background: linear-gradient(90deg, #047857, #059669);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
            transform: translateY(-2px);
            color: white;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">➕ Tambah Alat Observasi</h2>
                <p style="color: #a78bfa;">Registrasi alat baru ke dalam inventaris NebulaSky.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-4" style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: white;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
                <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control space-input rounded-3 py-2"
                            placeholder="Masukkan nama alat" value="{{ old('nama_alat') }}" required autocomplete="off">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Kategori</label>
                        <select name="kategori_id" class="form-select space-input rounded-3 py-2" required>
                            <option value="" disabled selected>-- Pilih Kategori Alat --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Stok Tersedia</label>
                        <input type="number" name="stok" class="form-control space-input rounded-3 py-2"
                            placeholder="Jumlah unit" min="0" value="{{ old('stok') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">kode alat</label>
                        <input type="string" name="kode_alat" class="form-control space-input rounded-3 py-2"
                            placeholder="" min="0" value="{{ old('kode_alat') }}" required>
                    </div>
<div class="mb-4">
                        <label class="form-label text-light fw-bold">Biaya Pinjam (Sewa)</label>
                        <input type="number" name="biaya_pinjam" class="form-control space-input rounded-3 py-2"
                            placeholder="Contoh: 50000 (Isi 0 jika gratis)" min="0" value="{{ old('biaya_pinjam') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Biaya Penalti Rusak/Hilang</label>
                        <input type="number" name="biaya_rusak" class="form-control space-input rounded-3 py-2"
                            placeholder="Contoh: 500000" min="0" value="{{ old('biaya_rusak') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Tarif Denda / Hari</label>
                        <input type="number" name="tarif_denda_per_hari" class="form-control space-input rounded-3 py-2"
                            placeholder="Contoh: 15000" min="0" value="{{ old('tarif_denda_per_hari') }}" required>
                    </div>
<div class="mb-4">
                        <label class="form-label text-light fw-bold">Foto Alat <span class="text-muted fw-normal small">(Opsional)</span></label>
                        <input type="file" name="poto" class="form-control space-input rounded-3 py-2" accept="image/*">
                        <div class="form-text mt-2" style="color: rgba(255, 255, 255, 0.4); font-size: 0.8rem;">
                            Format: JPG, JPEG, PNG. (Maksimal 2MB)
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-2 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                        <a href="{{ route('alat.index') }}" class="btn btn-outline-light rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-cosmic-success rounded-pill px-5 fw-bold">
                            🚀 Simpan Alat
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
@endsection
