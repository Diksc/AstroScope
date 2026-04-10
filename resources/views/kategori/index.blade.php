@extends('layout.dashboard')

@section('content')
<style>
    .btn-cosmic-success {
        background: linear-gradient(90deg, #059669, #10b981);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-cosmic-success:hover {
        background: linear-gradient(90deg, #047857, #059669);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
        color: white;
    }

    /* Customizing Bootstrap Accordion for Space Theme */
    .space-accordion {
        --bs-accordion-bg: rgba(255, 255, 255, 0.03);
        --bs-accordion-border-color: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border-radius: 1rem !important;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .accordion-item {
        background-color: transparent;
        border: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .accordion-item:last-child {
        border-bottom: none;
    }

    .accordion-button {
        background-color: rgba(255, 255, 255, 0.02);
        color: #e2e8f0;
        font-weight: 600;
        letter-spacing: 1px;
        box-shadow: none !important;
        transition: all 0.3s ease;
    }

    /* Efek saat accordion sedang terbuka */
    .accordion-button:not(.collapsed) {
        background-color: rgba(139, 92, 246, 0.15);
        color: white;
        border-left: 4px solid #a78bfa;
    }

    /* Mengubah warna panah accordion bawaan Bootstrap menjadi putih */
    .accordion-button::after {
        filter: invert(1) brightness(200%);
    }

    .accordion-body {
        background: rgba(0, 0, 0, 0.2);
        color: #cbd5e1;
    }

    /* Style untuk list alat di dalam accordion */
    .alat-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .alat-item {
        padding: 0.8rem 1rem;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.2s;
    }

    .alat-item:last-child {
        border-bottom: none;
    }

    .alat-item:hover {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
    }

    .stok-badge {
        font-size: 0.75rem;
        padding: 0.3em 0.8em;
        background: rgba(56, 189, 248, 0.15);
        border: 1px solid rgba(56, 189, 248, 0.4);
        color: #38bdf8;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div class="mb-3 mb-md-0">
        <h1 class="fw-bold mb-1" style="letter-spacing: 1px;">🌌 Kategori Alat</h1>
        <p style="color: #a78bfa;" class="mb-0">Klasifikasi instrumen observasi NebulaSky</p>
    </div>
    <div>
        <a href="{{ route('kategori.create') }}" class="btn btn-cosmic-success rounded-pill px-4 py-2 fw-bold shadow-lg">
            ➕ Tambah Kategori
        </a>
    </div>
</div>

<div class="accordion space-accordion" id="kategoriAccordion">

    @forelse($kategoris as $index => $kategori)
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading-{{ $index }}">
                <button class="accordion-button collapsed px-4 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $index }}" aria-expanded="false" aria-controls="collapse-{{ $index }}">
                    <span style="color: #38bdf8; margin-right: 12px; font-size: 1.2rem;">❖</span>
                    {{ $kategori->nama_kategori }}

                    <span class="badge bg-dark border border-secondary rounded-pill ms-3 text-light" style="font-size: 0.75rem;">
                        {{ $kategori->alat ? $kategori->alat->count() : 0 }} Alat
                    </span>
                </button>
            </h2>

            <div id="collapse-{{ $index }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $index }}" data-bs-parent="#kategoriAccordion">
                <div class="accordion-body p-4">

                    @if($kategori->alat && $kategori->alat->count() > 0)
                        <ul class="alat-list">
                            @foreach($kategori->alat as $alat)
                                <li class="alat-item">
                                    <div>
                                        <strong style="color: #e2e8f0;">{{ $alat->nama_alat }}</strong>
                                        <div style="font-size: 0.85rem; color: #94a3b8; margin-top: 2px;">
                                            Denda: Rp {{ number_format($alat->tarif_denda_per_hari, 0, ',', '.') }}/hari
                                        </div>
                                    </div>
                                    <span class="badge stok-badge rounded-pill">Stok: {{ $alat->stok }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-3 text-muted" style="font-style: italic;">
                            <span style="font-size: 1.5rem; display: block; margin-bottom: 5px;">🪐</span>
                            Belum ada alat di kategori ini.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @empty
        <div class="p-5 text-center text-light">
            <h5 class="text-muted">Belum ada kategori yang ditambahkan.</h5>
        </div>
    @endforelse

</div>
@endsection
