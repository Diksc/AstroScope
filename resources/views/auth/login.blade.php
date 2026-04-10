<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AstroScope Terminal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --space-black: #020617;
            --nebula-purple: #7c3aed;
            --nebula-blue: #3b82f6;
            --glass-white: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--space-black);
            background-image:
                radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.1) 0%, transparent 40%);
            min-height: 100vh;
            color: white;
            margin: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #stars-canvas {
            position: fixed;
            top: 0; left: 0; z-index: 0;
            pointer-events: none;
        }

        /* Bulan/Planet Dekorasi */
        .moon {
            position: fixed;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
        }

        /* Glassmorphism Login Card */
        .login-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .login-info-side {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(15, 23, 42, 0.9));
            padding: 60px;
            display: flex;
            flex-column: column;
            justify-content: center;
            border-right: 1px solid var(--glass-border);
        }

        .brand-name {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 4px;
            background: linear-gradient(to right, #fff, var(--nebula-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.8rem;
        }

        /* Input Styles */
        .space-input {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--glass-border) !important;
            color: white !important;
            padding: 12px 16px;
            transition: 0.3s;
        }

        .space-input:focus {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: var(--nebula-blue) !important;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.3) !important;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        /* Cosmic Button */
        .cosmic-btn {
            background: linear-gradient(135deg, var(--nebula-blue), var(--nebula-purple));
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .cosmic-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
            opacity: 0.9;
        }

        a.reg-link {
            color: var(--nebula-blue);
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        a.reg-link:hover {
            color: var(--nebula-purple);
            text-shadow: 0 0 8px rgba(124, 58, 237, 0.5);
        }
    </style>
</head>

<body>
    <canvas id="stars-canvas"></canvas>
    <div class="moon"></div>

    <div class="container d-flex justify-content-center">
        <div class="login-card row m-0">
            <div class="col-md-5 login-info-side d-none d-md-flex flex-column">
                <div class="mb-4">
                    <h1 class="brand-name mb-0">ASTROSCOPE</h1>
                    <p class="small text-muted" style="letter-spacing: 2px;">SECURE ACCESS TERMINAL</p>
                </div>
                <h2 class="fw-bold mt-4">Selamat Datang Kembali</h2>
                <p class="text-secondary mt-2">Masuk untuk mengelola dan memantau aset observasi luar angkasa Anda secara real-time.</p>

                <div class="mt-auto">
                    <div class="d-flex align-items-center gap-3 text-muted small">
                        <i class="fa-solid fa-satellite"></i>
                        <span>Orbit Status: Stable</span>
                    </div>
                </div>
            </div>

            <div class="col-md-7 p-5">
                <div class="text-center mb-5 d-md-none">
                    <h1 class="brand-name">ASTROSCOPE</h1>
                </div>

                <div class="px-lg-4">
                    <h3 class="fw-bold mb-4"><i class="fa-solid fa-key me-2 text-primary"></i> Login ke Orbit</h3>

                    <form method="POST" action="/login">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username / E-mail</label>
                            <div class="input-group">
                                <span class="input-group-text space-input border-end-0"><i class="fa-regular fa-user"></i></span>
                                <input type="text" name="username" class="form-control space-input border-start-0" placeholder="Masukkan identitas..." required autocomplete="off">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password Sistem</label>
                            <div class="input-group">
                                <span class="input-group-text space-input border-end-0"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" class="form-control space-input border-start-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn cosmic-btn w-100 text-white text-uppercase">
                            Inisialisasi Masuk <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-5">
                        <p class="small text-secondary">
                            Belum terdaftar dalam sistem?
                            <a href="/register" class="reg-link">Request Akses di sini</a>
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
