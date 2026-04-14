@extends('layout.dashboard')

@section('content')
<style>
    /* Tombol Export Kosmik */
    .btn-cosmic-danger {
        background: linear-gradient(90deg, #be123c, #e11d48);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-cosmic-danger:hover {
        background: linear-gradient(90deg, #9f1239, #be123c);
        box-shadow: 0 5px 15px rgba(225, 29, 72, 0.4);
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

    /* Custom Status Badges */
    .status-menunggu { background: rgba(250, 204, 21, 0.15); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.4); }
    .status-dipinjam { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4); }
    .status-terlambat { background: rgba(244, 63, 94, 0.15); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.4); }
    .status-selesai { background: rgba(74, 222, 128, 0.15); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.4); }
    .status-default { background: rgba(255, 255, 255, 0.1); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.3); }

    .alat-list {
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div class="mb-3 mb-md-0">
        <h1 class="fw-bold mb-1" style="letter-spacing: 1px;">📄 Laporan Transaksi</h1>
        <p style="color: #a78bfa;" class="mb-0">Rekapitulasi sirkulasi peminjaman alat NebulaSky</p>
    </div>
    <div>
        <a href="{{ route('laporan.pdf') }}" class="btn btn-cosmic-danger rounded-pill px-4 py-2 fw-bold shadow-lg" target="_blank">
            📄 Export PDF
        </a>
    </div>
</div>

<div class="glass-table-container rounded-4 shadow-lg overflow-hidden p-0">
    <div class="table-responsive">
        <table class="table glass-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $laporan)
                <tr>
                    <td class="fw-bold" style="color: #a78bfa;">
                        #{{ $laporan->id }}
                    </td>
                    <td style="color: #e2e8f0;">
                        {{ $laporan->user->name ?? $laporan->user->nama ?? '-' }}
                    </td>
                    <td style="color: #e2e8f0;">
                        <ul class="alat-list">
                            @foreach($laporan->details as $detail)
                                <li>• {{ $detail->alat->nama_alat ?? 'Alat Dihapus' }} <small class="text-secondary">({{ $detail->jumlah }}x)</small></li>
                            @endforeach
                        </ul>
                    </td>
                    <td style="color: #cbd5e1; font-size: 0.9rem;">
                        {{ \Carbon\Carbon::parse($laporan->created_at)->format('d M Y') }}
                    </td>
                    <td style="color: #cbd5e1; font-size: 0.9rem;">
                        {{ $laporan->tanggal_kembali ? \Carbon\Carbon::parse($laporan->tanggal_kembali)->format('d M Y') : '-' }}
                    </td>
                    <td class="text-center">
                        @php
                            $statusStr = strtolower($laporan->status);
                            $badgeClass = 'status-default';

                            if (str_contains($statusStr, 'menunggu')) $badgeClass = 'status-menunggu';
                            if (str_contains($statusStr, 'dipinjam')) $badgeClass = 'status-dipinjam';
                            if (str_contains($statusStr, 'terlambat')) $badgeClass = 'status-terlambat';
                            if (str_contains($statusStr, 'selesai')) $badgeClass = 'status-selesai';
                        @endphp

                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2" style="letter-spacing: 0.5px;">
                            {{ strtoupper($laporan->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        Belum ada data laporan transaksi untuk saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
