<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AstroScope</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --space-black: #020617;
            --nebula-purple: #7c3aed;
            --nebula-blue: #3b82f6;
            --glass-white: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--space-black);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(124, 58, 237, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(59, 130, 246, 0.08) 0%, transparent 40%);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        #stars-canvas {
            position: fixed;
            top: 0; left: 0; z-index: 0;
            pointer-events: none;
        }

        .glass-sidebar {
            background: rgba(2, 6, 23, 0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            z-index: 10;
            height: 100vh;
            position: sticky;
            top: 0;
        }

        .brand-section {
            padding: 2.5rem 1.5rem;
            text-align: center;
        }

        .brand-name {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            letter-spacing: 4px;
            background: linear-gradient(to right, #fff, var(--nebula-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            color:#f8fafc  !important;
        }

        .space-nav-link {
            color: var(--text-muted) !important;
            padding: 0.8rem 1.2rem;
            margin: 0.2rem 0;
            border-radius: 12px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .space-nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white !important;
        }

        .active-nav {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.1), rgba(124, 58, 237, 0.1)) !important;
            border: 1px solid rgba(124, 58, 237, 0.3) !important;
            color: white !important;
        }

        .stat-card {
            background: var(--glass-white);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.5rem;
            transition: 0.3s;
        }

        .stat-card:hover {
            border-color: var(--nebula-purple);
            transform: translateY(-5px);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .glass-container {
            background: var(--glass-white);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
        }

        .glass-table {
            color: var(--text-main);
            margin-bottom: 0;
        }

        .glass-table thead th {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            font-size: 0.7rem;
            text-transform: uppercase;
            padding: 1rem 1.2rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .glass-table td {
            padding: 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        .btn-cosmic {
            background: linear-gradient(135deg, var(--nebula-blue), var(--nebula-purple));
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            padding: 8px 18px;
        }

        .badge-cosmic {
            background: rgba(59, 130, 246, 0.1);
            color: var(--nebula-blue);
            border: 1px solid rgba(59, 130, 246, 0.2);
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
        }

        .user-welcome-text {
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body>
    <canvas id="stars-canvas"></canvas>

    <div class="container-fluid position-relative" style="z-index: 1;">
        <div class="row">
            <div class="col-md-2 p-0 glass-sidebar">
                <div class="brand-section">
                    <div class="brand-name">ASTROSCOPE</div>
                    <div class="small text-muted mt-1" style="letter-spacing: 2px; font-size: 0.50rem; ">COMMAND CENTER</div>
                </div>

                <div class="px-3 mt-4">
                    <nav class="nav flex-column">
                        <a href="/dashboard" class="space-nav-link {{ request()->is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-house-chimney-window"></i> Dashboard
                        </a>

                        <a href="{{ route('user.alat') }}" class="space-nav-link {{ request()->routeIs('katalog.index') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-satellite-dish"></i> Katalog Alat
                        </a>

                        <a href="/pinjam" class="space-nav-link {{ request()->is('pinjam*') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-shuttle-space"></i> Pinjam
                        </a>


                    </nav>

                    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')
                        <hr class="border-secondary mt-4 mb-3" style="opacity: 0.2">
                        <div class="text-muted small fw-bold px-3 mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">PANEL ADMIN</div>

                        <nav class="nav flex-column">
                            <a href="{{ route('alat.index') }}" class="space-nav-link {{ request()->routeIs('alat.*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-boxes-stacked"></i> Kelola Alat
                            </a>
                            <a href="{{ route('transaksi.index') }}" class="space-nav-link {{ request()->routeIs('transaksi.*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-clipboard-check"></i> Transaksi
                            </a>
                            </nav>
                    @endif
                </div>

                <div class="position-absolute bottom-0 w-100 p-4">
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 py-2 border-0 bg-transparent opacity-75">
                            <i class="fa-solid fa-power-off me-2"></i> Keluar Sesi
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-10 p-5">
                <div class="mb-5">
                    <h2 class="fw-bold mb-1 user-welcome-text">Selamat Datang, {{ Auth::user()->nama }}! 🌙</h2>
                    <p class="text-muted">Eksplorasi galaksi dimulai dari sini</p>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">🔭 Alat Tersedia</div>
                            <div class="stat-value text-info">{{ $data['alat_tersedia'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">📦 Total Pinjaman</div>
                            <div class="stat-value text-primary">{{ $data['pinjaman_saya'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">🛰 Aktif</div>
                            <div class="stat-value text-success">{{ $data['aktif'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">💸 Denda</div>
                            <div class="stat-value text-danger" style="font-size: 1.4rem; padding-top: 8px;">
                                Rp {{ number_format($data['denda_saya'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-container">
                    <div class="p-4 border-bottom border-white-5">
                        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Riwayat Aktivitas</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table glass-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayats as $riwayat)
                                    <tr>
                                        <td class="fw-bold text-info">#{{ $riwayat->id }}</td>
                                        <td>
                                            <span class="badge-cosmic text-uppercase">{{ $riwayat->status }}</span>
                                        </td>
                                        <td class="text-muted">{{ $riwayat->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            @if ($riwayat->status == 'dipinjam')
                                                <form action="{{ route('pengembalian.store', $riwayat->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-cosmic btn-sm">
                                                        🔄 Kembalikan
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-user-slash d-block mb-2 fs-3 opacity-25"></i>
                                            Belum ada data peminjaman terdeteksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('stars-canvas');
        const ctx = canvas.getContext('2d');
        let stars = [];
        function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        class Star {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 1.5;
                this.speed = Math.random() * 0.05;
                this.alpha = Math.random();
            }
            draw() {
                ctx.fillStyle = `rgba(255, 255, 255, ${this.alpha})`;
                ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fill();
            }
            update() {
                this.alpha += this.speed;
                if (this.alpha > 1 || this.alpha < 0) this.speed = -this.speed;
            }
        }
        function init() { resize(); for (let i = 0; i < 150; i++) stars.push(new Star()); }
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            stars.forEach(s => { s.draw(); s.update(); });
            requestAnimationFrame(animate);
        }
        window.addEventListener('resize', resize);
        init(); animate();
    </script>
</body>
</html>
