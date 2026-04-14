<?php

namespace App\Http\Controllers;

use App\Models\alat;
use Illuminate\Http\Request;
use App\Models\kategori;
use App\helpers\logHelper;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
{
    $query = Alat::with('kategori');

    if ($request->filled('search')) {
        $query->where('nama_alat', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Cek jika user tidak sedang melakukan sorting manual (stok_asc/desc)
    // maka berikan sorting default: data terbaru di atas
    if (!$request->filled('sort')) {
        $query->latest();
    } else {
        if ($request->sort == 'stok_asc') {
            $query->orderBy('stok', 'asc');
        }
        if ($request->sort == 'stok_desc') {
            $query->orderBy('stok', 'desc');
        }
    }

    $alats = $query->paginate(50);
    $kategoris = Kategori::all();
    $stokRendah = Alat::where('stok', '<=', 3)->count();

    return view('alat.index', compact('alats', 'kategoris', 'stokRendah'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = kategori::all();
        return view('alat.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{
    // 1. Validasi dilakukan paling awal
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer|min:0',
        'tarif_denda_per_hari' => 'required|integer|min:0',
        'kode_alat' => 'required',
        'poto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Opsional: Tambahan keamanan file
    ]);

    // 2. Ambil semua inputan
    $data = $request->all();

    // 3. Proses upload foto jika ada
    if ($request->hasFile('poto')) {
        $file = $request->file('poto');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        // Simpan ke storage/app/public/poto
        $file->storeAs('poto', $nama_file, 'public');

        // Timpa array 'poto' dengan nama file yang baru
        $data['poto'] = $nama_file;
    }

    // 4. Simpan ke database (CUKUP SATU KALI SAJA)
    Alat::create($data);

    // 5. Catat log dan alihkan halaman
    logHelper::simpan('Menambahkan alat:' . $request->nama_alat);

    return redirect()->route('alat.index')
        ->with('success', 'Data alat berhasil ditambahkan');
}
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $alat = Alat::with('kategori')->findOrFail($id);
        return view('alat.show', compact('alat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = kategori::all();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    // 1. Validasi Input (tanpa mewajibkan foto)
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer|min:0',
        'kode_alat' => 'required',
        'tarif_denda_per_hari' => 'required|integer|min:0',
        'biaya_pinjam' => 'required|integer|min:0',
        'biaya_rusak' => 'required|integer|min:0',
        'poto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Boleh kosong
    ]);

    $alat = Alat::findOrFail($id);
    $data = $request->all();

    // 2. Logika Update Foto
    if ($request->hasFile('poto')) {
        // A. Hapus foto lama dari storage (jika sebelumnya sudah punya foto)
        if ($alat->poto) {
            storage::disk('public')->delete('poto/' . $alat->poto);
        }

        // B. Simpan foto baru
        $file = $request->file('poto');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $file->storeAs('poto', $nama_file, 'public');

        // C. Masukkan nama file baru ke data yang akan diupdate
        $data['poto'] = $nama_file;
    } else {
        // JIKA USER TIDAK UPLOAD FOTO BARU:
        // Hapus array 'poto' dari request agar nama file lama di database tidak ikut tertimpa jadi null
        unset($data['poto']);
    }

    // 3. Update database
    $alat->update($data);

    logHelper::simpan('Memperbarui alat: ' . $request->nama_alat);

    // --- LOGIKA OTOMATISASI MASUK SAMPAH ---
    if ($alat->stok <= 0) {
        $alat->delete();
        return redirect()->route('alat.index')
            ->with('success', 'Stok habis! Alat otomatis dipindahkan ke tempat sampah.');
    }
    // ---------------------------------------

    return redirect()->route('alat.index')
        ->with('success', 'Data alat berhasil diperbarui');
}
    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
{
    $alat = Alat::findOrFail($id);
    $alat->delete(); // Soft Delete

    logHelper::simpan('Menghapus alat ke sampah: ' . $alat->nama_alat);

    return redirect()->route('alat.index')
        ->with('success', 'Alat berhasil dipindahkan ke tempat sampah');
}
    public function trash()
{
    $alats = Alat::onlyTrashed()->with('kategori')->latest()->paginate(50);
    return view('alat.trash', compact('alats'));
}

public function restore($id)
{
    $alat = Alat::withTrashed()->findOrFail($id);
    $alat->restore();

    return redirect()->route('alat.trash')->with('success', 'Alat berhasil dipulihkan!');
}

public function forceDelete($id)
{
    $alat = Alat::withTrashed()->findOrFail($id);
    $alat->forceDelete();

    return redirect()->route('alat.trash')->with('success', 'Alat dihapus permanen!');
}


 public function user(Request $request)
{
    $query = Alat::with('kategori');

    if ($request->filled('search')) {
        $query->where('nama_alat', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Cek jika user tidak sedang melakukan sorting manual (stok_asc/desc)
    // maka berikan sorting default: data terbaru di atas
    if (!$request->filled('sort')) {
        $query->latest();
    } else {
        if ($request->sort == 'stok_asc') {
            $query->orderBy('stok', 'asc');
        }
        if ($request->sort == 'stok_desc') {
            $query->orderBy('stok', 'desc');
        }
    }

    $alats = $query->paginate(50);
    $kategoris = Kategori::all();
    $stokRendah = Alat::where('stok', '<=', 3)->count();

    return view('alat.user', compact('alats', 'kategoris', 'stokRendah'));
}
}
