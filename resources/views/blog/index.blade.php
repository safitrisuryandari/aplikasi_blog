@extends('blog.layout')

@section('title','Beranda')

@section('content')

<div class="row g-4">

    <div class="col-md-8">

        <div class="p-4 text-white rounded-4 mb-4" style="background:#20364d;">
            <h1 class="fw-bold mb-2">Selamat Datang di Blog Kami 👋</h1>
            <p class="mb-0">
                Temukan artikel terbaru seputar teknologi, pendidikan,
                dan informasi menarik lainnya.
            </p>
        </div>

        @forelse($artikel as $item)

        <div class="card card-blog mb-4">

            @if($item->gambar)
                <img src="{{ asset('storage/gambar/'.$item->gambar) }}"
                     style="width:100%; height:260px; object-fit:cover; display:block;">
            @endif

            <div class="card-body p-4">

                <span class="badge-soft">
                    {{ $item->kategori->nama_kategori ?? '-' }}
                </span>

                <h3 class="mt-3 fw-bold">
                    {{ $item->judul }}
                </h3>

                <small class="text-muted">
                    ✍ {{ $item->penulis->nama_lengkap ?? '-' }}
                    •
                    📅 {{ $item->hari_tanggal }}
                </small>

                <p class="mt-3">
                    {{ substr(strip_tags($item->isi),0,150) }}...
                </p>

                <a href="{{ route('blog.detail',$item->id) }}"
                   class="btn btn-success rounded-pill px-4">
                    Baca Selengkapnya →
                </a>

            </div>

        </div>

        @empty

        <div class="alert alert-info">
            Belum ada artikel.
        </div>

        @endforelse

    </div>

    <div class="col-md-4">

        <div class="card sidebar-card sticky-top" style="top:20px;">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Kategori Artikel</h5>

                <a href="{{ route('blog.index') }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between">
                    Semua Artikel
                </a>

                @foreach($kategori as $k)
                    <a href="/?kategori={{ $k->id }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">

                        {{ $k->nama_kategori }}

                        <span class="badge bg-success rounded-pill">
                            {{ $k->artikel_count }}
                        </span>
                    </a>
                @endforeach

            </div>
        </div>

    </div>

</div>

@endsection