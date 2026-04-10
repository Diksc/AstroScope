@extends('layout.dashboard')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold mb-1">🗑️ Tempat Sampah Alat</h2>
        <p style="color: #a78bfa;">Data alat yang telah dihapus atau dinonaktifkan.</p>
    </div>
    <a href="{{ route('alat.index') }}" class="btn btn-outline-light rounded-pill">Kembali ke Inventaris</a>
</div>

<div class="card glass-panel shadow-lg rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover text-white mb-0">
            <thead style="background: rgba(255,255,255,0.05)">
                <tr>
                    <th>Nama Alat</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Tanggal Dihapus</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alats as $alat)
                <tr>
                    <td>{{ $alat->nama_alat }}</td>
                    <td><code>{{ $alat->kode_alat }}</code></td>
                    <td>{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $alat->deleted_at->format('d M Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('alat.restore', $alat->id) }}" class="btn btn-sm btn-success rounded-pill px-3">
                            Restore
                        </a>
                        <form action="{{ route('alat.forceDelete', $alat->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Hapus permanen?')">
                                Hapus Permanen
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">Tidak ada data di tempat sampah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
