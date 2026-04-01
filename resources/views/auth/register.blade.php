<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ Auth::check() ? 'Tambah Petugas' : 'Daftar' }} - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --soft-bg: #f8f9fa;
        }
        body { 
            background-color: var(--soft-bg);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .register-container {
            width: 100%;
            max-width: 550px;
            padding: 15px;
            margin: auto;
        }
        .card { 
            border-radius: 24px; 
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05) !important;
        }
        .input-group-text {
            border-radius: 12px 0 0 12px !important;
            background-color: #f1f5f9;
            border: none;
            color: #64748b;
        }
        .form-control, .form-select {
            border-radius: 0 12px 12px 0 !important;
            padding: 12px 15px;
            border: 2px solid #f1f5f9;
            background-color: #f1f5f9;
            transition: all 0.3s;
        }
        /* Style khusus untuk input yang error */
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: var(--primary-color);
            box-shadow: none;
        }
        .textarea-custom { 
            border-radius: 12px !important; 
            background-color: #f1f5f9;
            border: 2px solid #f1f5f9;
        }
        .btn-action { 
            border-radius: 14px; 
            padding: 14px; 
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                
                @if(Auth::check())
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted small fw-bold mb-4 d-inline-block">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                @endif

                <div class="text-center mb-4">
                    @if(Auth::check() && Auth::user()->role === 'administrator')
                        <div class="bg-primary bg-opacity-10 text-primary d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-person-plus-fill fs-2"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Tambah Petugas</h3>
                        <p class="text-muted">Buat akun untuk pengelola perpustakaan</p>
                    @else
                        <div class="bg-success bg-opacity-10 text-success d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-pencil-square fs-2"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Daftar Akun</h3>
                        <p class="text-muted">Mulai petualangan literasi Anda sekarang</p>
                    @endif
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-4 mb-4 small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ Auth::check() ? route('admin.users.store') : route('register') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="namaLengkap" class="form-control @error('namaLengkap') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('namaLengkap') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-secondary">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-at"></i></span>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username" value="{{ old('username') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 5 karakter" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control textarea-custom @error('alamat') is-invalid @enderror" rows="2" placeholder="Alamat sesuai KTP..." required>{{ old('alamat') }}</textarea>
                    </div>

                    @if(Auth::check() && Auth::user()->role === 'administrator')
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Role Petugas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                                <select name="role" class="form-select fw-bold @error('role') is-invalid @enderror">
                                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="administrator" {{ old('role') == 'administrator' ? 'selected' : '' }}>Administrator</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-action shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Petugas
                        </button>
                    @else
                        <button type="submit" class="btn btn-success w-100 btn-action shadow-sm mt-2">
                            Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                        <div class="mt-4 text-center">
                            <span class="small text-muted">Sudah punya akun?</span>
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-success small ms-1">Login</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted small">
                &copy; {{ date('Y') }} <strong>Pustaka Digital</strong>. 
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>