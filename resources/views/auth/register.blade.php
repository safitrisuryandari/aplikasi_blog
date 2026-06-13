<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun CMS Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .register-card {
            width: 420px;
            border: none;
            border-radius: 22px;
            box-shadow: 0 15px 35px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .register-header {
            background: #20364d;
            color: white;
            padding: 28px;
            text-align: center;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
        }
        .btn-register {
            background: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px;
            color: white;
            font-weight: bold;
        }
        .btn-register:hover {
            background: #1d4ed8;
            color: white;
        }
        .divider {
            border-top: 1px solid #e5e7eb;
            margin: 16px 0;
        }
    </style>
</head>
<body>

<div class="card register-card">
    <div class="register-header">
        <h3 class="fw-bold mb-1">CMS Blog</h3>
        <p class="mb-0">Buat akun untuk mengelola artikel</p>
    </div>

    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.proses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Depan</label>
                <input type="text"
                       name="nama_depan"
                       class="form-control"
                       placeholder="Masukkan nama depan"
                       value="{{ old('nama_depan') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Belakang <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="text"
                       name="nama_belakang"
                       class="form-control"
                       placeholder="Masukkan nama belakang"
                       value="{{ old('nama_belakang') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text"
                       name="user_name"
                       class="form-control"
                       placeholder="Masukkan username"
                       value="{{ old('user_name') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Minimal 6 karakter"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password"
                       required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus-fill me-2" viewBox="0 0 16 16">
                    <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                    <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5"/>
                </svg>
                Daftar Sekarang
            </button>
        </form>

        <div class="divider"></div>

        <p class="text-center text-muted mb-2" style="font-size: 0.9rem;">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: #2563eb;">
                Login di sini
            </a>
        </p>

        <div class="text-center mt-2">
            <a href="{{ route('blog.index') }}" class="text-decoration-none text-muted" style="font-size: 0.85rem;">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

</body>
</html>