@extends('layouts.app')

@section('title', 'Data Artikel')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1">Data Artikel</h3>
            <p class="text-muted mb-0">Kelola artikel yang tampil di halaman pengunjung.</p>
        </div>

        <a href="{{ route('artikel.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($artikel as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($item->gambar)
                        <img src="{{ asset('storage/gambar/' . $item->gambar) }}"
                             width="90" height="60"
                             style="object-fit: cover; border-radius: 10px;">
                    @else
                        <span class="badge bg-secondary">Tidak ada</span>
                    @endif
                </td>
                <td class="fw-semibold">{{ $item->judul }}</td>
                <td>{{ $item->penulis->nama_lengkap ?? '-' }}</td>
                <td>
                    <span class="badge bg-success">
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </span>
                </td>
                <td>{{ $item->hari_tanggal }}</td>
                <td>
                    <a href="{{ route('artikel.edit', $item->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('artikel.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus artikel ini?')"
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Belum ada artikel.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection