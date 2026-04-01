<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --soft-bg: #f0f2f5;
        }
        body { 
            background-color: var(--soft-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .card { 
            border-radius: 20px; 
            border: none;
            transition: transform 0.3s ease;
        }
        /* Efek fokus pada input group */
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-radius: 10px;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px !important;
        }
        .form-control {
            border-radius: 0 10px 10px 0 !important;
            padding: 12px;
        }
        .btn-primary { 
            border-radius: 12px; 
            padding: 12px; 
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .brand-icon {
            font-size: 3rem;
            background: linear-gradient(45deg, var(--primary-color), #00d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>

    <div class="login-container">
        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center small">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-icon mb-2">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Pustaka Digital</h3>
                    <p class="text-muted small">Akses koleksi buku dalam genggaman</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    {{-- Pesan Error Login --}}
                    @if($errors->any())
                        <div class="alert alert-danger py-2 border-0 small shadow-sm mb-3">
                            <div class="d-flex">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person text-primary"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-0" placeholder="Username Anda" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-lock text-primary"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 shadow">
                        Masuk Sekarang <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <span class="small text-muted">Belum punya akun?</span><br>
                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary small mt-1 d-inline-block">Buat Akun Baru</a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted opacity-75" style="font-size: 0.75rem;">
                &copy; {{ date('Y') }} <strong>Pustaka Digital</strong><br>
                Platform Perpustakaan Modern Berbasis Web
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>