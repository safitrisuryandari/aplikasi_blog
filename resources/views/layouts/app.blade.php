<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', config('app.blog_name', 'CMS Blog'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a8a, #2563eb);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 20px;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .content {
            margin-left: 270px;
            padding: 30px;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    {{-- Nama blog dari config, bisa diubah lewat .env --}}
    <h4>{{ config('app.blog_name', 'CMS Blog') }}</h4>

    <div class="text-center mb-3">
        @if(Auth::user()->foto)
            <img src="{{ asset('storage/foto/' . Auth::user()->foto) }}"
                 width="70"
                 height="70"
                 style="object-fit: cover; border-radius: 50%; border: 3px solid white;">
        @else
            <div style="width:70px;height:70px;border-radius:50%;background:white;color:#2563eb;display:flex;align-items:center;justify-content:center;margin:auto;font-weight:bold;font-size:24px;">
                {{ strtoupper(substr(Auth::user()->nama_depan, 0, 1)) }}
            </div>
        @endif

        <p class="mb-1 mt-2">Halo,</p>
        <strong>
            {{ Auth::user()->nama_depan ?? '' }}
            {{ Auth::user()->nama_belakang ?? '' }}
        </strong>
    </div>

    <hr>

    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('artikel.index') }}">Kelola Artikel</a>
    <a href="{{ route('kategori-artikel.index') }}">Kelola Kategori</a>
    <a href="{{ route('penulis.index') }}">Kelola Penulis</a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button class="btn btn-light w-100 text-danger">
            Logout
        </button>
    </form>
</div>

<div class="content">
    @if(session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if(session('gagal'))
        <div class="alert alert-danger">{{ session('gagal') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>