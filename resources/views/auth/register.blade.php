<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AstroScope Terminal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --space-black: #020617;
            --nebula-blue: #3b82f6;
            --nebula-purple: #7c3aed;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--space-black);
            /* Nebula Background lebih redup agar teks putih menonjol */
            background-image:
                radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.1) 0%, transparent 40%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #stars-canvas {
            position: fixed;
            top: 0; left: 0; z-index: 0;
            pointer-events: none;
        }

        /* Ukuran Card disamakan dengan Login (max-width: 900px) */
        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            z-index: 1;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
        }

        .info-side {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.9), rgba(15, 23, 42, 1));
            padding: 50px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-name {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 3px;
            background: linear-gradient(to right, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.6rem;
        }

        /* TULISAN LABEL - Putih Terang Solid */
        .form-label {
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 6px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* KOLOM INPUT - Putih Solid agar teks di dalamnya kontras */
        .space-input {
            background: #ffffff !important;
            border: none !important;
            color: #0f172a !important; /* Teks saat mengetik berwarna sangat gelap agar terbaca jelas */
            padding: 10px 15px;
            border-radius: 10px !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .space-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5) !important;
            transform: translateY(-1px);
        }

        .space-input::placeholder {
            color: #94a3b8 !important; /* Abu-abu placeholder yang jelas */
        }

        /* TOMBOL COSMIC */
        .cosmic-btn {
            background: linear-gradient(135deg, var(--nebula-blue), var(--nebula-purple));
            border: none;
            padding: 12px;
            border-radius: 10px;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .cosmic-btn:hover {
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.4);
            filter: brightness(1.1);
        }

        .reg-link {
            color: #38bdf8; /* Biru langit cerah agar terlihat di background gelap */
            text-decoration: none;
            font-weight: 700;
        }

        .text-white-glow {
            color: #ffffff;
            text-shadow: 0 0 10px rgba(255,255,255,0.2);
        }
    </style>
</head>

<body>
    <canvas id="stars-canvas"></canvas>

    <div class="container d-flex justify-content-center">
        <div class="login-card row m-0">
            <div class="col-md-5 info-side d-none d-md-flex flex-column justify-content-center">
                <div class="mb-4">
                    <h1 class="brand-name">ASTROSCOPE</h1>
                    <p class="small text-white opacity-50">STASIUN PENDAFTARAN</p>
                </div>
                <h3 class="fw-bold text-white">Siap Mengorbit?</h3>
                <p class="text-white opacity-75 small">Daftarkan identitas Anda untuk mulai meminjam alat observasi terbaik di galaksi AstroScope.</p>
            </div>

            <div class="col-md-7 p-5">
                <h3 class="fw-bold mb-4 text-white-glow">Buat Akun Baru</h3>

                <form method="POST" action="/register">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control space-input" placeholder="Masukkan nama lengkap..." required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control space-input" placeholder="Username unik..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="kelas" class="form-control space-input" placeholder="Kelas anda..." required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control space-input" placeholder="Sandi rahasia..." required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control space-input" placeholder="Ulangi sandi..." required>
                    </div>

                    <button type="submit" class="btn cosmic-btn w-100">
                        Daftar Sekarang <i class="fa-solid fa-rocket ms-2"></i>
                    </button>
                </form>

                <p class="text-center mt-4 small text-white opacity-75">
                    Sudah punya akun? <a href="/login" class="reg-link">Masuk ke Orbit</a>
                </p>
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
