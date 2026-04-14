@extends('layout.dashboard')

@section('content')
<style>
    /* --- INPUT SEARCH & FILTER --- */
    .space-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border-radius: 12px;
        padding: 12px 15px;
        transition: 0.3s;
    }
    .space-control:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: #3b82f6;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
        color: white;
        outline: none;
    }
    .space-control::placeholder { color: #94a3b8; }
    .space-control option { background: #0f172a; color: white; }

    /* --- CARD ALAT & HOVER OVERLAY --- */
    .alat-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        height: 100%;
        transition: all 0.4s ease;
    }
    .alat-card:hover {
        border-color: #38bdf8; /* Ubah warna hover menjadi biru langit khas user */
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
    }

    /* Badge Stok & Kategori */
    .stok-badge {
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
        border: 1px solid rgba(56, 189, 248, 0.4);
        padding: 0.3em 0.8em;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
    }
    .cat-badge {
        background: rgba(167, 139, 250, 0.15);
        color: #c084fc;
        border: 1px solid rgba(167, 139, 250, 0.4);
        padding: 0.3em 0.8em;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    /* Overlay yang muncul saat di-hover */
    .alat-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.95); /* Latar belakang lebih pekat sedikit */
        backdrop-filter: blur(5px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: all 0.3s ease;
        padding: 1.5rem;
        text-align: center;
        transform: translateY(20px);
    }
    .alat-card:hover .alat-overlay {
        opacity: 1;
        transform: translateY(0);
    }


 .alat-img {
            width: 100%;
            height: 200px;
            /* Tingginya sedikit ditambah agar lebih lega */
            object-fit: contain;
            /* <-- INI KUNCINYA: Menampilkan foto utuh tanpa dipotong */
            background-color: #ffffff;
            /* Menyamarkan background asli foto */
            border-radius: 12px;
            margin-bottom: 1rem;
            padding: 10px;
            /* Memberi ruang bernapas pada gambar */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div class="mb-3 mb-md-0">
        <h1 class="fw-bold mb-1 text-white" style="letter-spacing: 1px;">🔭 Katalog Alat</h1>
        <p style="color: #cbd5e1;" class="mb-0">Jelajahi ketersediaan alat observasi luar angkasa AstroScope</p>
    </div>
    </div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="input-group">
            <span class="input-group-text space-control border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" id="searchInput" class="form-control space-control border-start-0" placeholder="Cari nama alat (cth: Teleskop)..." autocomplete="off">
        </div>
    </div>
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text space-control border-end-0"><i class="fa-solid fa-filter text-muted"></i></span>
            <select id="filterKategori" class="form-select space-control border-start-0">
                <option value="all">🌌 Semua Kategori</option>
            </select>
        </div>
    </div>
</div>

<div class="row g-4" id="alatContainer">
    <div class="col-12 text-center py-5 d-none" id="emptyState">
        <i class="fa-solid fa-satellite-dish fa-3x text-white opacity-25 mb-3"></i>
        <p class="text-white opacity-50">Alat tidak ditemukan di galaksi ini.</p>
    </div>

    @foreach($alats as $alat)
    <div class="col-md-6 col-lg-4 alat-item"
         data-nama="{{ strtolower($alat->nama_alat) }}"
         data-kategori="{{ strtolower($alat->kategori->nama_kategori ?? 'Tanpa Kategori') }}">

        <div class="alat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                 <img src="{{ $alat->poto ? asset('storage/poto/' . $alat->poto) : 'https://via.placeholder.com/300x180?text=No+Image' }}"
                        alt="{{ $alat->nama_alat }}" class="alat-img">

            </div> <div class="cat-badge">
                    {{ $alat->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                </div>
                <div class="stok-badge">
                    <i class="fa-solid fa-box-open me-1"></i> {{ $alat->stok }}
                </div>
            <h5 class="fw-bold text-white mb-1">{{ $alat->nama_alat }}</h5>
            <div class="mt-3 p-2 rounded" style="background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.05);">
                <div class="text-success fw-bold small mb-1">
                    <i class="fa-solid fa-tag me-1"></i> Sewa: Rp {{ number_format($alat->biaya_pinjam, 0, ',', '.') }}
                </div>
                <div class="text-warning fw-bold small mb-1">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Telat: Rp {{ number_format($alat->tarif_denda_per_hari, 0, ',', '.') }}/hr
                </div>
                <div class="text-danger fw-bold small">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Rusak: Rp {{ number_format($alat->biaya_rusak, 0, ',', '.') }}
                </div>
            </div>
            ```
            <div class="alat-overlay">
                <h5 class="fw-bold text-white mb-2">{{ $alat->nama_alat }}</h5>
                <div class="w-100 text-start px-3 mb-4">
                    <p class="small text-white opacity-75 mb-1">
                        <i class="fa-solid fa-tags w-20px text-center"></i> Kategori: <strong>{{ $alat->kategori->nama_kategori ?? '-' }}</strong>
                    </p>
                    <p class="small text-white opacity-75 mb-1">
                        <i class="fa-solid fa-box w-20px text-center"></i> Stok: <strong>{{ $alat->stok }} Unit</strong>
                    </p>
                </div>

                @if($alat->stok > 0)
                    <div class="w-100 px-3">
                        <div class="border border-success text-success bg-success bg-opacity-10 rounded-3 py-2 fw-bold">
                            ✅ Tersedia
                        </div>
                    </div>
                @else
                    <div class="w-100 px-3">
                        <div class="border border-danger text-danger bg-danger bg-opacity-10 rounded-3 py-2 fw-bold">
                            ❌ Kosong (Sedang Dipinjam)
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterKategori = document.getElementById('filterKategori');
        const alatItems = document.querySelectorAll('.alat-item');
        const emptyState = document.getElementById('emptyState');

        const categories = new Set();
        alatItems.forEach(item => {
            const cat = item.getAttribute('data-kategori');
            if(cat && cat !== 'tanpa kategori') categories.add(cat);
        });

        categories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat;
            option.textContent = cat.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            filterKategori.appendChild(option);
        });

        function filterTools() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedCategory = filterKategori.value;
            let visibleCount = 0;

            alatItems.forEach(item => {
                const nama = item.getAttribute('data-nama');
                const kategori = item.getAttribute('data-kategori');

                const matchesSearch = nama.includes(searchTerm);
                const matchesCategory = (selectedCategory === 'all') || (kategori === selectedCategory);

                if (matchesSearch && matchesCategory) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if(visibleCount === 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }

        searchInput.addEventListener('input', filterTools);
        filterKategori.addEventListener('change', filterTools);
    });
</script>
@endsection
