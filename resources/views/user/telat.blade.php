@extends('layout.dashboard')

@section('content')

<div class="mb-4 mt-5">
    <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">⚠️ Radar Keterlambatan</h2>
    <p style="color: #f87171;" class="mb-0">Anomali durasi peminjaman terdeteksi pada kru berikut</p>
</div>

<div class="glass-table-container rounded-4 shadow-lg overflow-hidden p-0">
    <div class="table-responsive">
        <table class="table glass-table">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Alat Astronomi</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($keterlambatan as $item)
                    <tr>
                        <td class="fw-bold" style="color: #e2e8f0;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="log-user-badge shadow-sm" style="width: 32px; height: 32px; font-size: 0.8rem; background: var(--nebula-purple);">
                                    {{ strtoupper(substr($item->user->nama ?? 'U', 0, 1)) }}
                                </div>
                                {{ $item->user->nama ?? 'Unknown User' }}
                            </div>
                        </td>
                        <td style="color: #94a3b8;">
                            <i class="fa-solid fa-satellite-dish me-1 text-info"></i>
                            {{ $item->alat->nama_alat ?? 'Alat Tidak Ditemukan' }}
                        </td>
                        <td style="color: #cbd5e1;">
                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}
                        </td>
                        <td class="fw-bold text-danger">
                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}
                            <small class="d-block opacity-75 fw-normal" style="font-size: 0.7rem;">
                                ({{ \Carbon\Carbon::parse($item->tanggal_kembali)->diffForHumans() }})
                            </small>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: rgba(225, 29, 72, 0.15); color: #fb7185; border: 1px solid rgba(225, 29, 72, 0.4); letter-spacing: 0.5px;">
                                OVERDUE
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fa-solid fa-meteor mb-3 d-block opacity-25" style="font-size: 3rem; color: #4ade80;"></i>
                            <span class="text-muted">Luar angkasa aman. Tidak ada alat yang terlambat dikembalikan.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
