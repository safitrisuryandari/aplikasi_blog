<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Data Kategori Artikel</h3>

    @if(session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <a href="{{ route('kategori-artikel.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">Dashboard</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        @foreach($kategori as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_kategori }}</td>
            <td>{{ $item->keterangan }}</td>
            <td>
                <a href="{{ route('kategori-artikel.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('kategori-artikel.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
</body>
</html>