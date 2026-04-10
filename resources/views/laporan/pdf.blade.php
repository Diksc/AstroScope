<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - NebulaSky</title>
    <style>
        /* CSS Dasar yang Aman untuk PDF (PDF-Safe) */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333333;
            margin: 0;
            padding: 20px;
        }

        /* Kop Surat / Header */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1e1b4b;
            padding-bottom: 15px;
        }
        .brand-title {
            color: #1e1b4b;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 1px;
        }
        .brand-subtitle {
            color: #64748b;
            font-size: 12px;
            margin: 5px 0 0 0;
        }

        /* Info Dokumen */
        .doc-info {
            margin-bottom: 20px;
            font-size: 12px;
        }
        .doc-info p {
            margin: 2px 0;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #1e1b4b;
            color: #ffffff;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 8px;
            vertical-align: middle;
        }

        /* Zebra Striping untuk kemudahan membaca */
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Footer */
        .footer {
            margin-top: 50px;
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="brand-title">NEBULASKY</h1>
        <p class="brand-subtitle">Pusat Peminjaman Alat Observasi Luar Angkasa</p>
    </div>

    <div class="doc-info">
        <h2 style="margin: 0 0 10px 0; font-size: 16px; color: #0f172a;">Laporan Transaksi Ekspedisi</h2>
        <p><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y - H:i') }}</p>
        <p><strong>Total Data:</strong> {{ count($laporans) }} Transaksi</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">ID</th>
                <th width="25%">Peminjam</th>
                <th width="20%">Tanggal Pinjam</th>
                <th width="22%">Denda</th>
                <th width="25%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
            <tr>
                <td><strong>#{{ $laporan->id }}</strong></td>
                <td>{{ $laporan->user->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($laporan->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td>
                    @if($laporan->total_denda > 0)
                        <span style="color: #e11d48; font-weight: bold;">Rp {{ number_format($laporan->total_denda, 0, ',', '.') }}</span>
                    @else
                        <span style="color: #94a3b8;">-</span>
                    @endif
                </td>
                <td>
                    @php
                        // Logika warna status yang aman untuk PDF menggunakan inline style
                        $statusStr = strtolower($laporan->status);
                        $bgColor = '#64748b'; // Default Abu-abu

                        if (str_contains($statusStr, 'menunggu')) $bgColor = '#f59e0b'; // Kuning
                        if (str_contains($statusStr, 'dipinjam')) $bgColor = '#0284c7'; // Biru
                        if (str_contains($statusStr, 'terlambat')) $bgColor = '#e11d48'; // Merah
                        if (str_contains($statusStr, 'selesai')) $bgColor = '#16a34a'; // Hijau
                    @endphp

                    <span style="background-color: {{ $bgColor }}; color: #ffffff; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase;">
                        {{ $laporan->status }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">
                    Tidak ada data transaksi yang dilaporkan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini di-*generate* secara otomatis oleh Sistem NebulaSky.</p>
    </div>

</body>
</html>
