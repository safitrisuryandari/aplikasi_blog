@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="card card-custom p-4 mb-4">
    <h2 class="fw-bold">Selamat Datang 👋</h2>

    <p class="text-muted">
        Halo, <b>{{ Auth::user()->nama_depan }} {{ Auth::user()->nama_belakang }}</b>
    </p>

    <p>
        Waktu login: <b>{{ session('waktu_login') }}</b>
    </p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <h2 class="fw-bold text-primary">{{ $totalArtikel }}</h2>
            <p class="mb-0">Total Artikel</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <h2 class="fw-bold text-success">{{ $totalPenulis }}</h2>
            <p class="mb-0">Total Penulis</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <h2 class="fw-bold text-warning">{{ $totalKategori }}</h2>
            <p class="mb-0">Total Kategori</p>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-md-4">
        <a href="{{ route('artikel.index') }}" class="text-decoration-none">
            <div class="card card-custom p-4 text-center">
                <h4>Artikel</h4>
                <p class="text-muted mb-0">Kelola data artikel</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('kategori-artikel.index') }}" class="text-decoration-none">
            <div class="card card-custom p-4 text-center">
                <h4>Kategori</h4>
                <p class="text-muted mb-0">Kelola kategori artikel</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('penulis.index') }}" class="text-decoration-none">
            <div class="card card-custom p-4 text-center">
                <h4>Penulis</h4>
                <p class="text-muted mb-0">Kelola data penulis</p>
            </div>
        </a>
    </div>
</div>

@endsection