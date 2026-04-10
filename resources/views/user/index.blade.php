@extends('layout.dashboard')

@section('content')
    <style>
        /* Tombol Tambah (Sukses) */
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

        /* Tabel Transparan */
        .glass-table-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-table {
            color: white;
            margin-bottom: 0;
        }

        .glass-table th,
        .glass-table td {
            background-color: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            vertical-align: middle;
        }

        .glass-table th {
            color: #cbd5e1;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }

        .glass-table tbody tr {
            transition: background-color 0.3s ease;
        }

        .glass-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        /* Tombol Aksi */
        .btn-cosmic-warning {
            background: linear-gradient(90deg, #d97706, #f59e0b);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-cosmic-warning:hover {
            background: linear-gradient(90deg, #b45309, #d97706);
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        .btn-cosmic-danger {
            background: linear-gradient(90deg, #be123c, #e11d48);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-cosmic-danger:hover {
            background: linear-gradient(90deg, #9f1239, #be123c);
            box-shadow: 0 4px 10px rgba(225, 29, 72, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        /* Badges Role */
        .role-admin {
            background: rgba(167, 139, 250, 0.15);
            color: #c084fc;
            border: 1px solid rgba(167, 139, 250, 0.4);
        }

        .role-petugas {
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.4);
        }

        .role-user {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.4);
        }
    </style>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="fw-bold mb-1" style="letter-spacing: 1px;">👤 Data User</h1>
            <p style="color: #a78bfa;" class="mb-0">Manajemen kru dan penjelajah NebulaSky</p>
        </div>
        <div>
            <a href="{{ route('user.create') }}" class="btn btn-cosmic-success rounded-pill px-4 py-2 fw-bold shadow-lg">
                ➕ Tambah Kru
            </a>
        </div>
    </div>

    <div class="glass-table-container rounded-4 shadow-lg overflow-hidden p-0">
        <div class="table-responsive">
            <table class="table glass-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="fw-bold" style="color: #e2e8f0; font-size: 1.05rem;">
                                {{ $user->nama }}
                            </td>
                            <td style="color: #94a3b8;">
                                {{ $user->username }}
                            </td>
                            <td>
                                @php
                                    // Menentukan warna badge berdasarkan role
                                    $roleClass = 'role-user'; // Default
                                    if (strtolower($user->role) == 'admin') {
                                        $roleClass = 'role-admin';
                                    }
                                    if (strtolower($user->role) == 'petugas') {
                                        $roleClass = 'role-petugas';
                                    }
                                @endphp

                                <span class="badge {{ $roleClass }} rounded-pill px-3 py-2"
                                    style="letter-spacing: 0.5px;">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('user.edit', $user->id) }}"
                                        class="btn btn-sm btn-cosmic-warning rounded-pill px-3 fw-bold">
                                        ✏️ Edit
                                    </a>
                                    @if ($user->role !== 'admin' && $user->id !== Auth::user())
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kru ini dari sistem?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-cosmic-danger rounded-pill px-3 fw-bold">
                                                🗑 Hapus
                                            </button>
                                        </form>
                                    @else
                                        {{-- Tampilkan icon kunci atau badge jika tidak boleh dihapus --}}
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold" disabled
                                            title="Akses Dibatasi">
                                            🔒 Protected
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Belum ada data user.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
