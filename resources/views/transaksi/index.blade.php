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

    /* Modal Styling Kosmik */
    .modal-cosmic {
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
    }
    .modal-cosmic .form-select {
        color-scheme: dark;
    }
    .modal-cosmic .form-select option {
        background-color: #0f172a;
        color: white;
    }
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

                                {{-- APPROVAL RETURN (Tombol Saja, Modalnya di luar tabel) --}}
                                @if($transaksi->status == 'mengajukan_pengembalian')
                                    <button type="button" class="btn btn-cosmic-warning btn-sm rounded-pill px-3 fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalKembali{{ $transaksi->id }}">
                                        🔄 Konfirmasi Terima
                                    </button>
                                @endif

                                {{-- STATUS FINAL --}}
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

@foreach($transaksis as $transaksi)
    @if($transaksi->status == 'mengajukan_pengembalian')
        <div class="modal fade" id="modalKembali{{ $transaksi->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content modal-cosmic rounded-4">

                    <div class="modal-header border-secondary px-4">
                        <h5 class="modal-title fw-bold text-warning" style="letter-spacing: 1px;">
                            📦 Cek Kondisi Instrumen
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('pengembalian.setuju', $transaksi->id) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4 text-white">
                            <div class="d-flex justify-content-between mb-4 border-bottom border-secondary pb-3">
                                <div>
                                    <span class="text-secondary small d-block">Nama Penjelajah</span>
                                    <span class="fw-bold fs-5">{{ $transaksi->user->nama ?? '-' }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="text-secondary small d-block">Jatuh Tempo</span>
                                    <span class="fw-bold fs-5 {{ now()->startOfDay() > \Carbon\Carbon::parse($transaksi->tanggal_jatuh_tempo)->startOfDay() ? 'text-danger' : 'text-success' }}">
                                        {{ \Carbon\Carbon::parse($transaksi->tanggal_jatuh_tempo)->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-dark table-bordered border-secondary align-middle mb-0">
                                    <thead class="text-center text-secondary" style="font-size: 0.8rem; text-transform: uppercase;">
                                        <tr>
                                            <th>Nama Alat</th>
                                            <th>Qty</th>
                                            <th width="45%">Kondisi Pengembalian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transaksi->details as $detail)
                                        <tr>
                                            <td>{{ $detail->alat->nama_alat ?? 'Alat tidak ditemukan' }}</td>
                                            <td class="text-center">{{ $detail->jumlah }}</td>
                                            <td>
                                                <select name="kondisi[{{ $detail->id }}]" class="form-select bg-dark text-white border-secondary" required style="font-size: 0.9rem;">
                                                    <option value="baik">✅ Kondisi Baik (Aman)</option>
                                                    <option value="rusak_ringan">⚠️ Rusak Ringan</option>
                                                    <option value="rusak_berat">❌ Rusak Berat / Hilang</option>
                                                </select>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3" style="color: #fb923c; font-size: 0.8rem;">
                                <i class="fa-solid fa-circle-info me-1"></i>
                                Pastikan mengecek kondisi fisik secara teliti. Denda akan otomatis dikalkulasi sesuai kondisi yang Anda pilih.
                            </div>
                        </div>

                        <div class="modal-footer border-secondary px-4">
                            <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-cosmic-warning rounded-pill px-4 fw-bold text-dark">
                                <i class="fa-solid fa-save me-1"></i> Selesaikan Transaksi
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        @endif
@endforeach
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Cari semua elemen yang memiliki class 'modal'
        const modals = document.querySelectorAll('.modal');

        // Pindahkan semuanya langsung ke dalam tag <body>
        modals.forEach(function (modal) {
            document.body.appendChild(modal);
        });
    });
</script>
@endsection
