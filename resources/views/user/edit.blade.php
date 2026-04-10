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
        border-color: #8b5cf6 !important; /* Warna ungu nebula untuk mode 'edit' */
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.3) !important;
    }

    /* Mengubah warna latar dropdown agar teks terlihat jelas */
    .space-input option {
        background-color: #0f172a;
        color: white;
    }

    .btn-cosmic-primary {
        background: linear-gradient(90deg, #6366f1, #8b5cf6);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-cosmic-primary:hover {
        background: linear-gradient(90deg, #4f46e5, #7c3aed);
        box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">⚙️ Edit Data Kru</h2>
            <p style="color: #a78bfa;">Perbarui informasi atau hak akses kru sistem NebulaSky.</p>
        </div>

        <div class="card glass-panel shadow-lg rounded-4 p-4 p-md-5">
            <form method="POST" action="{{ route('user.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="form-control space-input rounded-3 py-2" placeholder="Masukkan nama" required autocomplete="off">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control space-input rounded-3 py-2" placeholder="Masukkan username" required autocomplete="off">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Password</label>
                        <input type="password" name="password" class="form-control space-input rounded-3 py-2" placeholder="Kosongkan jika tidak ingin diubah">
                        <small class="text-muted mt-1" style="font-size: 0.8rem;">*Abaikan jika tidak ingin mengganti password</small>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Akses / Role</label>
                        <select name="role" class="form-select space-input rounded-3 py-2" required>
                            <option value="" disabled>-- Pilih Hak Akses --</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Komandan)</option>
                            <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas (Pengawas)</option>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User (Penjelajah)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label text-light fw-bold" style="letter-spacing: 0.5px;">Kelas / Divisi</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" class="form-control space-input rounded-3 py-2" placeholder="Masukkan kelas (misal: XII MIPA 1)" required autocomplete="off">
                </div>

                <div class="d-flex justify-content-end gap-3 mt-2 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <a href="{{ route('user.index') }}" class="btn btn-outline-light rounded-pill px-4">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-cosmic-primary rounded-pill px-5 fw-bold">
                        🔄 Update Kru
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
