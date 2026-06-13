<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PenulisController extends Controller
{
    public function index()
    {
        $penulis = Penulis::orderBy('id', 'desc')->get();
        return view('penulis.index', compact('penulis'));
    }

    public function create()
    {
        return view('penulis.create');
    }

    public function store(Request $request)
    {
        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/foto', $namaFoto);
        }

        Penulis::create([
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
            'password' => Hash::make($request->password),
            'foto' => $namaFoto,
        ]);

        return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $penulis = Penulis::findOrFail($id);
        return view('penulis.edit', compact('penulis'));
    }

    public function update(Request $request, string $id)
    {
        $penulis = Penulis::findOrFail($id);

        $namaFoto = $penulis->foto;

        if ($request->hasFile('foto')) {
            if ($penulis->foto) {
                Storage::delete('public/foto/' . $penulis->foto);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/foto', $namaFoto);
        }

        $data = [
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
            'foto' => $namaFoto,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $penulis->update($data);

        return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $penulis = Penulis::findOrFail($id);

        if ($penulis->foto) {
            Storage::delete('public/foto/' . $penulis->foto);
        }

        $penulis->delete();

        return redirect()->route('penulis.index')->with('sukses', 'Penulis berhasil dihapus.');
    }
}