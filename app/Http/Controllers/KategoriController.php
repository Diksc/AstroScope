<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\kategori;

class KategoriController extends Controller
{
  public function index()
{
    $kategoris = Kategori::with('alats')->get();

    return view('kategori.index', [
        'kategoris' => $kategoris
    ]);
}

    public function create()
    {
        return view('kategori.create');
    }
    public function store(Request $request)
    {
        kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);
        return redirect()->route('kategori.index')
            ->with('succes', 'kategori berhasil di tambahkan');
    }
    public function edit($id)
    {
        $kategori = kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }
    public function update(Request $request, $id)
    {
        $kategori = kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);
        return redirect()->route('kategori.index')
            ->with('succes', 'kategori berhasil diupdate');
    }
    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('kategori.index')
            ->with('succes', 'kategori berhasil dihapus');
    }
}
