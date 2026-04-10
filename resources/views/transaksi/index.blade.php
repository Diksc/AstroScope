@extends('layout.dashboard')

@section('content')
<style>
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

    .glass-table th, .glass-table td {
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

    /* Cosmic Buttons */
    .btn-cosmic-success {
        background: linear-gradient(90deg, #059669, #10b981);
        color: white; border: none; transition: all 0.3s ease;
    }
    .btn-cosmic-success:hover {
        background: linear-gradient(90deg, #047857, #059669);
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.4); transform: translateY(-2px); color: white;
    }

    .btn-cosmic-danger {
        background: linear-gradient(90deg, #be123c, #e11d48);
        color: white; border: none; transition: all 0.3s ease;
    }
    .btn-cosmic-danger:hover {
        background: linear-gradient(90deg, #9f1239, #be123c);
        box-shadow: 0 4px 10px rgba(225, 29, 72, 0.4); transform: translateY(-2px); color: white;
    }

    .btn-cosmic-warning {
        background: linear-gradient(90deg, #d97706, #f59e0b);
        color: white; border: none; transition: all 0.3s ease;
    }
    .btn-cosmic-warning:hover {
        background: linear-gradient(90deg, #b45309, #d97706);
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.4); transform: translateY(-2px); color: white;
    }

    /* Glow Badges */
    .status-menunggu { background: rgba(250, 204, 21, 0.15); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.4); }
    .status-return { background: rgba(249, 115, 22, 0.15); color: #fb923c; border: 1px solid rgba(249, 115, 22, 0.4); }
    .status-dipinjam { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4); }
    .status-selesai { background: rgba(74, 222, 128, 0.15); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.4); }
    .status-ditolak { background: rgba(244, 63, 94, 0.15); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.4); }
    .status-default { background: rgba(255, 255, 255, 0.1); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.3); }
</style>

<div class="mb-4">
    <h1 class="fw-bold mb-1" style="letter-spacing: 1px;">🛰 Approval Transaksi</h1>
    <p style="color: #a78bfa;" class="mb-0">Pusat persetujuan peminjaman dan pengembalian instrumen observasi.</p>
</div>

<div class="glass-table-container rounded-4 shadow-lg overflow-hidden p-0">
    <div class="table-responsive">
        <table class="table glass-table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Penjelajah</th>
                    <th>Status Saat Ini</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tindakan (Aksi)</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="fw-bold" style="color: #a78bfa;">#{{ $transaksi->id }}</td>
                        <td style="color: #e2e8f0;">{{ $transaksi->user->nama ?? '-' }}</td>

                        <td>
                            @php
                                $statusStr = strtolower($transaksi->status);
                                $badgeClass = 'status-default';

                                if (str_contains($statusStr, 'menunggu')) $badgeClass = 'status-menunggu';
                                elseif (str_contains($statusStr, 'mengajukan_pengembalian')) $badgeClass = 'status-return';
                                elseif (str_contains($statusStr, 'dipinjam')) $badgeClass = 'status-dipinjam';
                                elseif (str_contains($statusStr, 'selesai')) $badgeClass = 'status-selesai';
                                elseif (str_contains($statusStr, 'ditolak')) $badgeClass = 'status-ditolak';
                            @endphp

                            <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2" style="letter-spacing: 0.5px;">
                                {{ strtoupper(str_replace('_', ' ', $transaksi->status)) }}
                            </span>
                        </td>

                        <td style="color: #94a3b8;">{{ $transaksi->tanggal_pinjam }}</td>
                        <td style="color: #94a3b8;">{{ $transaksi->tanggal_jatuh_tempo }}</td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                {{-- APPROVAL PINJAM --}}
                                @if($transaksi->status == 'menunggu')
                                    <form action="{{ route('transaksi.setuju', $transaksi->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-cosmic-success btn-sm rounded-pill px-3 fw-bold">
                                            ✅ Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('transaksi.tolak', $transaksi->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menolak pengajuan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-cosmic-danger btn-sm rounded-pill px-3 fw-bold">
                                            ❌ Tolak
                                        </button>
                                    </form>
                                @endif

                                {{-- APPROVAL RETURN --}}
                                @if($transaksi->status == 'mengajukan_pengembalian')
                                    <form action="{{ route('pengembalian.setuju', $transaksi->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-cosmic-warning btn-sm rounded-pill px-3 fw-bold text-dark">
                                            🔄 Konfirmasi Terima
                                        </button>
                                    </form>
                                @endif

                                {{-- STATUS FINAL (Jika tidak ada tombol aksi yang bisa ditekan) --}}
                                @if($transaksi->status == 'dipinjam' || $transaksi->status == 'selesai' || $transaksi->status == 'ditolak')
                                    <span style="color: #64748b; font-size: 0.85rem; font-style: italic;">
                                        Tidak ada aksi tertunda
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <span style="font-size: 1.5rem; display: block; margin-bottom: 5px;">☕</span>
                            Semua tenang. Belum ada antrean pengajuan transaksi saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
