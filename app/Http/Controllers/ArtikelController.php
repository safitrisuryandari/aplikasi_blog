<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Penulis;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->orderBy('id', 'desc')->get();
        return view('artikel.index', compact('artikel'));
    }

    public function create()
    {
        $penulis = Penulis::all();
        $kategori = KategoriArtikel::all();
        return view('artikel.create', compact('penulis', 'kategori'));
    }

    public function store(Request $request)
    {
        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/gambar', $namaGambar);
        }

        Artikel::create([
            'id_penulis' => $request->id_penulis,
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'hari_tanggal' => $request->hari_tanggal,
        ]);

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $penulis = Penulis::all();
        $kategori = KategoriArtikel::all();
        return view('artikel.edit', compact('artikel', 'penulis', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $namaGambar = $artikel->gambar;

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::delete('public/gambar/' . $artikel->gambar);
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/gambar', $namaGambar);
        }

        $artikel->update([
            'id_penulis' => $request->id_penulis,
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'hari_tanggal' => $request->hari_tanggal,
        ]);

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar) {
            Storage::delete('public/gambar/' . $artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('artikel.index')->with('sukses', 'Artikel berhasil dihapus.');
    }
}