<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroScope - Command Center</title>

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
                radial-gradient(circle at 10% 10%, rgba(124, 58, 237, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* Star Background Canvas */
        #stars-canvas {
            position: fixed;
            top: 0; left: 0; z-index: 0;
            pointer-events: none;
        }

        /* Sidebar Styling */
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

        /* Navigation Links */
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
            transform: translateX(5px);
        }

        .active-nav {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.1), rgba(124, 58, 237, 0.1)) !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
            color: white !important;
        }

        /* Cosmic Alerts */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 320px;
        }

        .cosmic-alert {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(12px);
            color: white;
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .cosmic-alert-success { border-left: 4px solid #4ade80; }
        .cosmic-alert-danger { border-left: 4px solid #f43f5e; }

        .btn-logout {
            background: transparent;
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: #ef4444;
        }

        /* Main Content Transition */
        .main-content {
            position: relative;
            z-index: 1;
        }
    </style>
</head>

<body>
    <canvas id="stars-canvas"></canvas>

    <div class="alert-container">
        @if(session('success'))
            <div class="alert cosmic-alert cosmic-alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2 text-success"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert cosmic-alert cosmic-alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i> {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 glass-sidebar">
                <div class="brand-section">
                    <div class="brand-name">ASTROSCOPE</div>
                    <div class="small text-muted mt-1 text-uppercase" style="letter-spacing: 2px; font-size: 0.55rem;">
                        {{ auth()->user()->role ?? 'Guest' }} Terminal
                    </div>
                </div>

                @php
                    $role = auth()->user()->role ?? 'guest';
                @endphp

                <div class="mt-2">
                    <nav class="nav flex-column">
                        <a href="/dashboard" class="space-nav-link {{ request()->is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard
                        </a>

                        @if ($role == 'admin')
                            <a href="{{ route('alat.index') }}" class="space-nav-link {{ request()->routeIs('alat.*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-telescope"></i> Data Alat
                            </a>

                            <a href="/user" class="space-nav-link {{ request()->is('user*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-users-gear"></i> Data User
                            </a>
                        @endif

                        @if ($role == 'petugas')
                            <a href="/transaksi" class="space-nav-link {{ request()->is('transaksi*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-clipboard-check"></i> Approval
                            </a>
                            <a href="/laporan" class="space-nav-link {{ request()->is('laporan*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-file-invoice"></i> Laporan
                            </a>
                        @endif

                        @if ($role == 'user')
                            <a href="{{ route('user.alat') }}" class="space-nav-link {{ request()->routeIs('katalog.index') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-satellite-dish"></i> Katalog Alat
                        </a>
                            <a href="/pinjam" class="space-nav-link {{ request()->is('pinjam*') ? 'active-nav' : '' }}">
                                <i class="fa-solid fa-shuttle-space"></i> Pinjam Alat
                            </a>

                        @endif
                    </nav>
                </div>

                <div class="position-absolute bottom-0 w-100 p-4">
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="btn btn-logout w-100 py-2">
                            <i class="fa-solid fa-power-off me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-10 p-5 main-content">
                @yield('content')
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

        // Auto Close Alert
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                let alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 3000);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
