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
    <div class="col-md-6">

        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">🌌 Tambah Kategori</h2>
            <p style="color: #a78bfa;">Buat klasifikasi baru untuk instrumen observasi.</p>
        </div>

        <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
            <form method="POST" action="{{ route('kategori.store') }}">
                @csrf

                <div class="mb-5">
                    <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Nama Kategori</label>
                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control space-input rounded-3 py-2"
                        placeholder="Contoh: Lensa Astrofotografi"
                        required
                        autocomplete="off"
                    >
                </div>

                <div class="d-flex justify-content-end gap-3 mt-2 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <a href="{{ route('kategori.index') }}" class="btn btn-outline-light rounded-pill px-4">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-cosmic-success rounded-pill px-5 fw-bold">
                        💾 Simpan
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
