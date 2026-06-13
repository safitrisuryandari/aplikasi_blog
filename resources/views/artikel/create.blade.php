@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-3">Tambah Artikel</h3>

    <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Artikel</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <select name="id_penulis" class="form-control" required>
                @foreach($penulis as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama_depan }} {{ $p->nama_belakang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="id_kategori" class="form-control" required>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Artikel</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="hari_tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Artikel</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection