<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Command Center - AstroScope</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --space-black: #020617;
            --nebula-purple: #7c3aed;
            --nebula-blue: #3b82f6;
            --admin-gold: #fde047;
            --glass-white: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #ffffff;
            --text-muted: #cbd5e1;
            --sidebar-width: 260px;
            /* Lebar Sidebar Tetap */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--space-black);
            background-image:
                radial-gradient(circle at 50% 0%, rgba(124, 58, 237, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 0% 100%, rgba(59, 130, 246, 0.1) 0%, transparent 50%);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            display: flex;
            /* Gunakan Flexbox untuk layout utama */
        }

        #stars-canvas {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
            width: 100vw;
            height: 100vh;
        }

        /* --- SIDEBAR FIX --- */
        .glass-sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: rgba(2, 6, 23, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            height: 100vh;
            position: fixed;
            /* Fixed agar menempel di kiri */
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand-section {
            padding: 2.5rem 1.5rem;
            text-align: center;
        }

        .brand-name {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            letter-spacing: 3px;
            background: linear-gradient(to right, #ffffff, var(--admin-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 15px rgba(253, 224, 71, 0.3);
        }

        .space-nav-link {
            color: #e2e8f0 !important;
            padding: 0.8rem 1.2rem;
            margin: 0.3rem 1rem;
            border-radius: 12px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 500;
        }

        .space-nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
        }

        .active-nav {
            background: linear-gradient(90deg, rgba(253, 224, 71, 0.1), rgba(124, 58, 237, 0.1)) !important;
            border: 1px solid rgba(253, 224, 71, 0.2) !important;
            color: white !important;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.4);
        }

        /* --- MAIN CONTENT FIX --- */
        .main-content {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            /* Beri jarak selebar sidebar */
            padding: 2.5rem 3rem;
            /* Spasi yang konsisten */
            position: relative;
            z-index: 1;
            min-height: 100vh;
        }

        .welcome-title {
            background: linear-gradient(to right, #ffffff, var(--admin-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }

        .text-white-glow {
            color: #e2e8f0;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        /* Stats Card */
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            padding: 1.8rem;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-icon {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            opacity: 0.05;
            transform: rotate(-15deg);
        }

        .stat-label {
            color: #93c5fd;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }

        /* Log Items */
        .log-container {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 1.5rem;
            margin-top: 2rem;
            /* Jarak dari stats card */
        }

        .log-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.2rem;
            margin-bottom: 1rem;
        }

        .log-user-badge {
            width: 40px;
            height: 40px;
            background: var(--nebula-purple);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        .log-activity-text {
            color: #ffffff;
            font-weight: 400;
        }

        .log-user-name {
            color: var(--admin-gold);
            font-weight: 700;
        }

        .time-badge {
            background: rgba(0, 0, 0, 0.4);
            color: #38bdf8 !important;
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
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

    <aside class="glass-sidebar">
        <div class="brand-section">
            <div class="brand-name">ASTROSCOPE</div>
            <div class="small text-white opacity-75 mt-1"
                style="letter-spacing: 2px; font-size: 0.55rem; font-weight: 700;">ROOT AUTHORITY</div>
        </div>

        <div class="mt-4 flex-grow-1">
            <nav class="nav flex-column">
                <a href="/dashboard" class="space-nav-link {{ request()->is('dashboard') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-terminal text-warning"></i> Dashboard
                </a>

                <a href="/user" class="space-nav-link {{ request()->is('user*') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-users-gear text-success"></i> Data User
                </a>
            </nav>
        </div>

        <div class="p-4 text-center mt-auto">
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn btn-logout w-100 py-2 fw-bold shadow-sm">
                    <i class="fa-solid fa-power-off me-2"></i> Terminate
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <div class="mb-5">
            <h2 class="fw-bold mb-1 welcome-title">Selamat Datang, {{ Auth::user()->nama }}! 🚀</h2>
            <p class="text-white-glow">Pusat kendali infrastruktur utama AstroScope</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('alat.index') }}" class="text-decoration-none text-white"
                    {{ request()->routeIs('alat.*') ? 'active-nav' : '' }}">
                    <div class="stat-card clickable-card">
                        <i class="fa-solid fa-microscope stat-icon"></i>
                        <div class="stat-label">🔭 Total Alat</div>
                        <div class="stat-value text-info">{{ $data['jumlah_alat'] }}</div>
                    </div>
                </a>

            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fa-solid fa-shuttle-space stat-icon"></i>
                    <div class="stat-label">🛰 Dipinjam</div>
                    <div class="stat-value text-primary">{{ $data['dipinjam'] }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fa-solid fa-radiation stat-icon"></i>
                    <div class="stat-label">⚠ Terlambat</div>
                    <div class="stat-value text-danger">{{ $data['terlambat'] }}</div>
                </div>
            </div>
        </div>

        <div class="log-container">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h5 class="mb-0 fw-bold text-white"><i class="fa-solid fa-satellite-dish me-2 text-warning"></i>LOG
                    AKTIVITAS SISTEM</h5>
                <span class="badge bg-primary px-3">LIVE FEED</span>
            </div>

            @forelse($logs as $log)
                <div class="log-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="log-user-badge shadow-sm">
                            {{ strtoupper(substr($log->user->nama ?? 'S', 0, 1)) }}
                        </div>
                        <div>
                            <div class="log-user-name">{{ $log->user->nama ?? 'System Core' }}</div>
                            <div class="log-activity-text">{{ $log->aktivitas }}</div>
                        </div>
                    </div>

                    <div class="text-end d-flex flex-column align-items-end">
                        <div class="mb-2" style="color: #93c5fd; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">
                            <i class="fa-regular fa-calendar-days me-1"></i> {{ $log->created_at->translatedFormat('d F Y') }}
                        </div>
                        <span class="time-badge">
                            <i class="fa-regular fa-clock me-1"></i> {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                    </div>
            @empty
                <div class="text-center py-5">
                    <i class="fa-solid fa-ghost fs-1 text-white opacity-25 mb-3"></i>
                    <p class="text-white opacity-50">Tidak ada aktivitas terdeteksi.</p>
                </div>
            @endforelse
        </div>
    </main>

    <script>
        // Animasi Bintang (Sama seperti sebelumnya)
        const canvas = document.getElementById('stars-canvas');
        const ctx = canvas.getContext('2d');
        let stars = [];

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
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
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
            update() {
                this.alpha += this.speed;
                if (this.alpha > 1 || this.alpha < 0) this.speed = -this.speed;
            }
        }

        function init() {
            resize();
            for (let i = 0; i < 200; i++) stars.push(new Star());
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            stars.forEach(s => {
                s.draw();
                s.update();
            });
            requestAnimationFrame(animate);
        }
        window.addEventListener('resize', resize);
        init();
        animate();
    </script>
</body>

</html>
