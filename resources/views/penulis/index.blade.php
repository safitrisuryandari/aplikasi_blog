@extends('layouts.app')

@section('title', 'Data Penulis')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Penulis</h3>
        <a href="{{ route('penulis.create') }}" class="btn btn-primary">+ Tambah Penulis</a>
    </div>

    <table class="table table-bordered table-hover">
        <tr class="table-primary">
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>

        @foreach($penulis as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if($item->foto)
                    <img src="{{ asset('storage/foto/' . $item->foto) }}" width="60" height="60" style="object-fit:cover;border-radius:50%;">
                @else
                    -
                @endif
            </td>
            <td>{{ $item->nama_depan }} {{ $item->nama_belakang }}</td>
            <td>{{ $item->user_name }}</td>
            <td>
                <a href="{{ route('penulis.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('penulis.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus penulis?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection