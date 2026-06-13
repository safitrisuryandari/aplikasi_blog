@extends('layouts.app')

@section('title', 'Edit Penulis')

@section('content')
<div class="card card-custom p-4">
    <h3>Edit Penulis</h3>

    <form action="{{ route('penulis.update', $penulis->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="nama_depan" class="form-control mb-3" value="{{ $penulis->nama_depan }}" required>
        <input type="text" name="nama_belakang" class="form-control mb-3" value="{{ $penulis->nama_belakang }}" required>
        <input type="text" name="user_name" class="form-control mb-3" value="{{ $penulis->user_name }}" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Kosongkan jika tidak diganti">

        @if($penulis->foto)
            <img src="{{ asset('storage/foto/' . $penulis->foto) }}" width="90" class="mb-3 rounded">
        @endif

        <input type="file" name="foto" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
        <a href="{{ route('penulis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection