@extends('layout.dashboard')

@section('content')
<style>

    .astro-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        color: #fff;
    }

    .table-astro {
        color: #e2e8f0;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-astro thead th {
        border: none;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 15px;
    }

    .table-astro tbody tr {
        background: rgba(30, 41, 59, 0.5);
        transition: transform 0.2s, background 0.2s;
    }

    .table-astro tbody tr:hover {
        background: rgba(51, 65, 85, 0.8);
        transform: scale(1.005);
    }

    .table-astro td {
        border: none;
        padding: 15px;
        vertical-align: middle;
    }

    .table-astro td:first-child { border-radius: 10px 0 0 10px; }
    .table-astro td:last-child { border-radius: 0 10px 10px 0; }

    .avatar-circle {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.85rem;
        margin-right: 12px;
    }

    .badge-alat {
        background: rgba(59, 130, 246, 0.1);
        color: #60a5fa;
        border: 1px solid rgba(59, 130, 246, 0.3);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8rem;
    }

    .status-pill {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-dipinjam {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border: 1px solid #3b82f6;
    }

    .status-terlambat {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid #ef4444;
    }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1">{{ $title }}</h2>
            <p class="text-secondary small">{{ $deskripsi }}</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm px-3 rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="astro-card">
        <div class="table-responsive p-3">
            <table class="table table-astro">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Alat yang Dipinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="text-secondary">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($transaksi->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $transaksi->user->name ?? 'Unknown User' }}</div>
                                    <div class="text-secondary small">{{ $transaksi->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @foreach($transaksi->details as $detail)
                                <div class="mb-1">
                                    <span class="badge-alat">
                                        {{ $detail->alat->nama_alat }}
                                        <span class="text-white ms-1">x{{ $detail->jumlah }}</span>
                                    </span>
                                </div>
                            @endforeach
                        </td>
                        <td>
                            <div class="small">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <div class="small {{ $transaksi->tanggal_kembali < now() ? 'text-danger' : '' }}">
                                {{ $transaksi->tanggal_kembali ?? '-' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="status-pill {{ $transaksi->tanggal_kembali < now() ? 'status-terlambat' : 'status-dipinjam' }}">
                                {{ $transaksi->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            Tidak ada data transaksi ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $transaksis->links() }}
    </div>
</div>
@endsection
