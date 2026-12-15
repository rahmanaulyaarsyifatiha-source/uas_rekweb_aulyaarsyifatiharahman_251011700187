<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola — Kebun Aulya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --forest: #1f4d3a;
            --leaf: #3fa66a;
            --cream: #f7f5ef;
            --terracotta: #e07a3f;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 20%, rgba(63, 166, 106, 0.28), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(224, 122, 63, 0.22), transparent 45%),
                linear-gradient(135deg, #163729 0%, #1f4d3a 55%, #2b664c 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .login-card {
            background: rgba(247, 245, 239, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 1.25rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
        }
        .brand-badge {
            width: 56px;
            height: 56px;
            border-radius: 1rem;
            background: linear-gradient(135deg, var(--forest), var(--leaf));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            box-shadow: 0 10px 20px rgba(31, 77, 58, 0.25);
        }
        .btn-forest {
            background-color: var(--forest);
            border-color: var(--forest);
            color: #fff;
            font-weight: 600;
            padding: 0.7rem 1rem;
            border-radius: 0.75rem;
        }
        .btn-forest:hover {
            background-color: #16392b;
            border-color: #16392b;
            color: #fff;
        }
        .form-control:focus {
            border-color: var(--leaf);
            box-shadow: 0 0 0 0.2rem rgba(63, 166, 106, 0.2);
        }
        .demo-box {
            background-color: #ebf5ee;
            border: 1px dashed var(--leaf);
            border-radius: 0.75rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="login-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="brand-badge mb-3">
                <i class="bi bi-flower1"></i>
            </div>
            <h1 class="h4 fw-bold text-dark mb-1">Kebun Aulya</h1>
            <p class="text-secondary small mb-0">Masuk untuk mengelola data tanaman kebun</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-person text-secondary"></i></span>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        class="form-control @error('username') is-invalid @enderror"
                        placeholder="Masukkan username"
                        autofocus
                    >
                </div>
                @error('username')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock text-secondary"></i></span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                    >
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-secondary" for="remember">
                    Ingat sesi saya
                </label>
            </div>

            <button type="submit" class="btn btn-forest w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
            </button>
        </form>

        <div class="demo-box p-3 mb-3">
            <div class="fw-semibold text-success mb-1"><i class="bi bi-key me-1"></i> Akun Demo Pengelola</div>
            <div class="text-dark">
                Username: <code>aulya</code><br>
                Password: <code>aulya187</code>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-decoration-none small fw-semibold" style="color: var(--forest);">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Depan
            </a>
        </div>
    </div>

    <p class="text-center text-white-50 small mt-4 mb-0">
        &copy; 2026 Aulya Arsyifatiha Rahman &middot; 251011700187 &middot; Rekayasa Web UNPAM
    </p>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
