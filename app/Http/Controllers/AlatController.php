<?php

namespace App\Http\Controllers;

use App\Models\alat;
use Illuminate\Http\Request;
use App\Models\kategori;
use app\helpers\logHelper;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer|min:0',
        'tarif_denda_per_hari' => 'required|integer|min:0',
        'kode_alat' => 'required'
    ]);

    Alat::create($request->all());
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
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer|min:0',
        'tarif_denda_per_hari' => 'required|integer|min:0'
    ]);

    $alat = Alat::findOrFail($id);
    $alat->update($request->all());

    logHelper::simpan('Memperbarui alat:' . $request->nama_alat);

    // --- LOGIKA OTOMATISASI MASUK SAMPAH ---
    if ($alat->stok <= 0) {
        $alat->delete(); // Ini akan memicu Soft Delete (masuk ke trash)
        return redirect()->route('alat.index')
            ->with('success', 'Stok habis! Alat otomatis dipindahkan ke tempat sampah.');
    }
    // ---------------------------------------

    return redirect()->route('alat.index')
        ->with('success', 'Data alat berhasil diupdate');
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
