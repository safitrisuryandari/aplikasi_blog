@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-3">Edit Artikel</h3>

    <form action="{{ route('artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul Artikel</label>
            <input type="text" name="judul" class="form-control"
                   value="{{ $artikel->judul }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <select name="id_penulis" class="form-control" required>
                @foreach($penulis as $p)
                    <option value="{{ $p->id }}"
                        {{ $artikel->id_penulis == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_depan }} {{ $p->nama_belakang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="id_kategori" class="form-control" required>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}"
                        {{ $artikel->id_kategori == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Artikel</label>
            <textarea name="isi" class="form-control" rows="5" required>{{ $artikel->isi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date"
                   name="hari_tanggal"
                   class="form-control"
                   value="{{ $artikel->hari_tanggal }}"
                   required>
        </div>

        @if($artikel->gambar)
            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>
                <br>
                <img src="{{ asset('storage/gambar/' . $artikel->gambar) }}"
                     width="150"
                     class="img-thumbnail">
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Ganti Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button class="btn btn-success">
            Update
        </button>

        <a href="{{ route('artikel.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>
@endsection