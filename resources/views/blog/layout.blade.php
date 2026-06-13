<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Blog Kami')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar-blog {
            background: #20364d;
            padding: 20px 0;
        }

        .navbar-blog a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
        }

        .brand-title {
            color: white;
            font-weight: bold;
            font-size: 22px;
        }

        .brand-sub {
            color: #b8c6d6;
            font-size: 13px;
        }

        .card-blog {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(0,0,0,.08);
            background: white;
        }

        .thumb {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
        }

        .badge-soft {
            background: #e8f5e9;
            color: #198754;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .sidebar-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 22px rgba(0,0,0,.08);
            background: white;
        }

        footer {
            background: #20364d;
            color: white;
            padding: 22px;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="navbar-blog">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <div class="brand-title">Blog Kami</div>
            <div class="brand-sub">Artikel terbaru seputar teknologi dan pengembangan web</div>
        </div>

        <div>
            <a href="{{ route('blog.index') }}">Beranda</a>
            <a href="{{ route('blog.index') }}">Artikel</a>
            <a href="{{ route('login') }}">Login CMS</a>
        </div>
    </div>
</div>

<div class="container py-5">
    @yield('content')
</div>

<footer>
    <div class="container">
        <h5>CMS Blog Laravel</h5>
        <p class="mb-1">Ujian Akhir Semester Pemrograman Web</p>
        <small>Dibuat oleh safitri suryandari_240605110074</small>
    </div>
</footer>

</body>
</html>