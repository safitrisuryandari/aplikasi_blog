@extends('layouts.app')

@section('title', 'Tambah Penulis')

@section('content')
<div class="card card-custom p-4">
    <h3>Tambah Penulis</h3>

    <form action="{{ route('penulis.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="nama_depan" class="form-control mb-3" placeholder="Nama depan" required>
        <input type="text" name="nama_belakang" class="form-control mb-3" placeholder="Nama belakang" required>
        <input type="text" name="user_name" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <label>Foto</label>
        <input type="file" name="foto" class="form-control mb-3">

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('penulis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection