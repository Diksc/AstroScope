<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - AstroScope</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --space-black: #020617;
            --nebula-purple: #7c3aed;
            --nebula-blue: #3b82f6;
            --warning-amber: #f59e0b;
            --danger-red: #ef4444;
            --glass-white: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--space-black);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(59, 130, 246, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(124, 58, 237, 0.05) 0%, transparent 40%);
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

        /* Sidebar Control Panel */
        .glass-sidebar {
            background: rgba(2, 6, 23, 0.9);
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
            font-size: 1.2rem;
            letter-spacing: 3px;
            background: linear-gradient(to right, #fff, var(--nebula-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .space-nav-link {
            color: var(--text-muted) !important;
            padding: 0.8rem 1.2rem;
            margin: 0.3rem 1rem;
            border-radius: 12px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .space-nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white !important;
        }

        .active-nav {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.1), rgba(124, 58, 237, 0.1)) !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
            color: white !important;
        }

        /* Control Cards */
        .stat-card {
            background: var(--glass-white);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.5rem;
            transition: 0.3s;
            position: relative;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; height: 60%; width: 4px;
            border-radius: 0 4px 4px 0;
        }

        .card-waiting::before { background: var(--warning-amber); box-shadow: 0 0 10px var(--warning-amber); }
        .card-borrowed::before { background: var(--nebula-blue); box-shadow: 0 0 10px var(--nebula-blue); }
        .card-late::before { background: var(--danger-red); box-shadow: 0 0 10px var(--danger-red); }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: var(--danger-red);
            color: white;
        }

        .user-welcome-text {
            background: linear-gradient(to right, #fff, var(--nebula-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
          .clickable-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .text-decoration-none {
            text-decoration: none !important;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;

        }

        .clickable-card:hover {
            background: rgba(255, 255, 255, 0.1);
            /* Sedikit lebih terang */
            border-color: var(--nebula-blue);
            transform: translateY(-5px);
            /* Efek melayang sedikit */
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
                    <div class="small text-muted mt-1" style="letter-spacing: 2px; font-size: 0.55rem;">OFFICER TERMINAL</div>
                </div>

                <div class="mt-4">
                    <nav class="nav flex-column">
                        <a href="/dashboard" class="space-nav-link {{ request()->is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Dashboard
                        </a>

                        <a href="/laporan" class="space-nav-link {{ request()->is('laporan*') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-file-invoice"></i> Laporan
                        </a>
                    </nav>
                </div>

                <div class="position-absolute bottom-0 w-100 p-4">
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="btn btn-logout w-100 py-2 fw-bold">
                            <i class="fa-solid fa-power-off me-2"></i> Shutdown
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-10 p-5">
                <div class="mb-5">
                    <h2 class="fw-bold mb-1 user-welcome-text">Selamat Datang, {{ Auth::user()->nama }}! 🛰</h2>
                    <p class="text-muted">Panel kendali sirkulasi inventaris AstroScope</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                         <a href="{{ route('transaksi.index') }}"  class="text-decoration-none text-white" {{ request()->routeIs('transaksi.*') ? 'active-nav' : '' }}">

                        <div class="stat-card card-waiting clickable-card">

                            <div class="stat-label">⏳ Menunggu Persetujuan</div>
                            <div class="stat-value" style="color: var(--warning-amber);">{{ $data['menunggu'] }}</div>
                            <small class="text-white">Permintaan butuh tindakan</small>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card card-borrowed clickable-card">
                            <a href="{{ route('petugas.dipinjam') }}" class="text-decoration-none tetx-white">
                            <div class="stat-label">🚀 Unit Sedang Dipinjam</div>
                            <div class="stat-value" style="color: var(--nebula-blue);">{{ $data['dipinjam'] }}</div>
                            <small class="text-white">Aset aktif di lapangan</small>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card card-late clickable-card">
                            <a href="{{ route('petugas.terlambat') }}" class="text-decoration-none text-white">
                            <div class="stat-label">⚠ Melebihi Batas Waktu</div>
                            <div class="stat-value" style="color: var(--danger-red);">{{ $data['terlambat'] }}</div>
                            <small class="text-white">Segera hubungi pengguna</small>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-4" style="background: rgba(59, 130, 246, 0.05); border-radius: 20px; border: 1px dashed var(--glass-border);">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-info text-info fs-4"></i>
                        <p class="mb-0 text-white small">
                            Gunakan menu <strong>Diatas</strong> untuk memvalidasi peminjaman baru atau <strong>Laporan</strong> untuk mengunduh rekapitulasi data bulanan.
                        </p>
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
