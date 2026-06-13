<?php

namespace App\Http\Controllers;

use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class KategoriArtikelController extends Controller
{
    public function index()
    {
        $kategori = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        KategoriArtikel::create($request->only('nama_kategori', 'keterangan'));

        return redirect()->route('kategori-artikel.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $kategori = KategoriArtikel::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $kategori = KategoriArtikel::findOrFail($id);
        $kategori->update($request->only('nama_kategori', 'keterangan'));

        return redirect()->route('kategori-artikel.index')->with('sukses', 'Kategori berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $kategori = KategoriArtikel::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori-artikel.index')->with('sukses', 'Kategori berhasil dihapus.');
    }
}