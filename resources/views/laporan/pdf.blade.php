<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - NebulaSky</title>
    <style>
        /* CSS Dasar yang Aman untuk PDF (PDF-Safe) */
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333333;
            margin: 0;
            padding: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e1b4b;
            padding-bottom: 10px;
        }

        .brand-title {
            color: #1e1b4b;
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }

        .brand-subtitle {
            color: #64748b;
            font-size: 11px;
            margin: 3px 0 0 0;
        }

        .doc-info {
            margin-bottom: 15px;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* Penting agar kolom tidak meluber */
        }

        th {
            background-color: #1e1b4b;
            color: #ffffff;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 5px;
            vertical-align: top;
            word-wrap: break-word; /* Menangani teks panjang */
        }

        .alat-list {
            margin: 0;
            padding: 0;
            list-style-type: none;
        }

        .alat-item {
            font-size: 9px;
            color: #475569;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="brand-title">NEBULASKY</h1>
        <p class="brand-subtitle">Pusat Peminjaman Alat Observasi Luar Angkasa</p>
    </div>

    <div class="doc-info">
        <h2 style="margin: 0 0 5px 0; font-size: 14px; color: #0f172a;">Laporan Transaksi Ekspedisi</h2>
        <table style="width: 50%; border: none;">
            <tr style="background: none;">
                <td style="border: none; padding: 0; width: 100px;"><strong>Tanggal Cetak</strong></td>
                <td style="border: none; padding: 0;">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
            </tr>
            <tr style="background: none;">
                <td style="border: none; padding: 0;"><strong>Total Data</strong></td>
                <td style="border: none; padding: 0;">: {{ $laporans->count() }} Transaksi</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="15%">Peminjam</th>
                <th width="30%">Alat yang Dipinjam</th>
                <th width="12%">Pinjam</th>
                <th width="12%">Kembali</th>
                <th width="13%">Denda</th>
                <th width="13%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
            <tr>
                <td>#{{ $laporan->id }}</td>
                <td>{{ $laporan->user->name ?? $laporan->user->nama ?? '-' }}</td>
                <td>
                    <ul class="alat-list">
                        @foreach($laporan->details as $detail)
                            <li class="alat-item">• {{ $detail->alat->nama_alat ?? 'Alat Dihapus' }} ({{ $detail->jumlah }})</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ \Carbon\Carbon::parse($laporan->created_at)->format('d/m/y') }}</td>
                <td>{{ $laporan->tanggal_kembali ? \Carbon\Carbon::parse($laporan->tanggal_kembali)->format('d/m/y') : '-' }}</td>
                <td>
                    @if($laporan->total_denda > 0)
                        <span style="color: #e11d48;">Rp {{ number_format($laporan->total_denda, 0, ',', '.') }}</span>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @php
                        $statusStr = strtolower($laporan->status);
                        $color = '#64748b';
                        if (str_contains($statusStr, 'menunggu')) $color = '#f59e0b';
                        if (str_contains($statusStr, 'dipinjam')) $color = '#0284c7';
                        if (str_contains($statusStr, 'terlambat')) $color = '#e11d48';
                        if (str_contains($statusStr, 'selesai')) $color = '#16a34a';
                    @endphp
                    <span style="color: {{ $color }}; font-weight: bold; text-transform: uppercase; font-size: 9px;">
                        {{ $laporan->status }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak otomatis oleh Sistem Manajemen NebulaSky pada {{ date('d/m/Y H:i') }}</p>
    </div>

</body>
</html>
