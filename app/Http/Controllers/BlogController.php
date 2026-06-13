<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriArtikel::withCount('artikel')->get();

        $artikel = Artikel::with(['penulis', 'kategori'])
            ->when($request->kategori, function ($query) use ($request) {
                $query->where('id_kategori', $request->kategori);
            })
            ->orderBy('hari_tanggal', 'desc')
            ->take(5)
            ->get();

        return view('blog.index', compact('artikel', 'kategori'));
    }

    public function detail($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);

        $artikelTerkait = Artikel::where('id_kategori', $artikel->id_kategori)
            ->where('id', '!=', $artikel->id)
            ->orderBy('hari_tanggal', 'desc')
            ->take(5)
            ->get();

        return view('blog.detail', compact('artikel', 'artikelTerkait'));
    }
}