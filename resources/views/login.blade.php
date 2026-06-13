<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login CMS Blog</title>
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
        .login-card {
            width: 420px;
            border: none;
            border-radius: 22px;
            box-shadow: 0 15px 35px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .login-header {
            background: #20364d;
            color: white;
            padding: 28px;
            text-align: center;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
        }
        .btn-login {
            background: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px;
            color: white;
            font-weight: bold;
        }
        .btn-login:hover {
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

<div class="card login-card">
    <div class="login-header">
        <h3 class="fw-bold mb-1">CMS Blog</h3>
        <p class="mb-0">Login untuk mengelola artikel</p>
    </div>

    <div class="card-body p-4">
        @if(session('gagal'))
            <div class="alert alert-danger">
                {{ session('gagal') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="user_name" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button class="btn btn-login w-100">
                Login
            </button>
        </form>

        {{-- Link daftar akun baru --}}
        <div class="divider"></div>
        <p class="text-center text-muted mb-2" style="font-size: 0.9rem;">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #2563eb;">
                Daftar di sini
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