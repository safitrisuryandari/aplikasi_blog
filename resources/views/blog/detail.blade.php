@extends('blog.layout')

@section('title', $artikel->judul)

@section('content')

<div class="row">

    <div class="col-md-8">

        <div class="card card-blog">

            @if($artikel->gambar)
                <img src="{{ asset('storage/gambar/'.$artikel->gambar) }}"
                     class="thumb">
            @endif

            <div class="card-body">

                <span class="badge-soft">
                    {{ $artikel->kategori->nama_kategori }}
                </span>

                <h2 class="mt-3">
                    {{ $artikel->judul }}
                </h2>

                <small class="text-muted">
                    {{ $artikel->penulis->nama_depan }}
                    {{ $artikel->penulis->nama_belakang }}
                    •
                    {{ $artikel->hari_tanggal }}
                </small>

                <hr>

                <p style="line-height: 1.9;">
                    {!! nl2br(e($artikel->isi)) !!}
                </p>

                <a href="{{ route('blog.index') }}"
                   class="btn btn-secondary mt-3">
                    ← Kembali ke Beranda
                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card sidebar-card">

            <div class="card-body">

                <h5 class="fw-bold mb-3">
                    Artikel Terkait
                </h5>

                @forelse($artikelTerkait as $item)

                <div class="mb-3 border-bottom pb-3">

                    @if($item->gambar)
                        <img src="{{ asset('storage/gambar/'.$item->gambar) }}"
                             width="100%"
                             style="height:80px;object-fit:cover;border-radius:8px;">
                    @endif

                    <h6 class="mt-2">
                        <a href="{{ route('blog.detail',$item->id) }}"
                           class="text-decoration-none text-dark">

                            {{ $item->judul }}

                        </a>
                    </h6>

                    <small class="text-muted">
                        {{ $item->hari_tanggal }}
                    </small>

                </div>

                @empty

                <p class="text-muted">
                    Tidak ada artikel terkait.
                </p>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection