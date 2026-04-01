<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Inter', sans-serif; 
            color: #334155;
        }
        .navbar { 
            backdrop-filter: blur(15px); 
            background-color: rgba(33, 37, 41, 0.9) !important; 
        }
        .card-menu { 
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
            border-radius: 24px; 
            border: none;
            background: #ffffff;
        }
        .card-menu:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1) !important; 
        }
        .icon-box { 
            width: 64px; 
            height: 64px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 18px; 
            margin: 0 auto 1.5rem;
        }
        .stat-card {
            border-radius: 20px;
            border: none;
            background: #fff;
            padding: 1.5rem;
            height: 100%;
        }
        .stat-label {
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
        }
        .welcome-banner {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            border: 1px solid rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <div class="bg-primary rounded-3 p-1 me-2 shadow-sm">
                    <i class="bi bi-book-half text-white fs-4"></i> 
                </div>
                <span class="tracking-tight">Pustaka<span class="text-primary">Digital</span></span>
            </a>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="text-light me-3 d-none d-md-block text-end">
                    <div class="fw-bold small line-height-1">{{ Auth::user()->namaLengkap }}</div>
                    <span class="badge bg-primary rounded-pill px-2" style="font-size: 0.65rem; font-weight: 700;">
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm px-3 rounded-pill fw-bold transition-all">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-banner p-4 p-md-5 rounded-4 shadow-sm d-flex align-items-center justify-content-between border-0">
                    <div>
                        <h2 class="fw-bold text-dark mb-2">Selamat Datang, {{ explode(' ', Auth::user()->namaLengkap)[0] }}! 👋</h2>
                        <p class="text-muted mb-0">
                            <i class="bi bi-calendar3 me-2 text-primary"></i> 
                            {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                    </div>
                    <div class="d-none d-lg-block">
                        <div class="bg-white p-3 rounded-circle shadow-sm border border-2 border-primary border-opacity-10">
                            <i class="bi bi-shield-check text-primary fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-6 col-lg-3">
                <div class="stat-card shadow-sm border-bottom border-primary border-4">
                    <div class="stat-label mb-2">Total Koleksi</div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Buku::count() }}</h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card shadow-sm border-bottom border-success border-4">
                    <div class="stat-label mb-2">Aktif Dipinjam</div>
                    <h2 class="fw-bold text-success mb-0">{{ \App\Models\Peminjaman::where('statusPeminjaman', 'Dipinjam')->count() }}</h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card shadow-sm border-bottom border-info border-4">
                    <div class="stat-label mb-2">Total Anggota</div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\User::where('role', 'peminjam')->count() }}</h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card shadow-sm border-bottom border-danger border-4">
                    <div class="stat-label mb-2">Terlambat</div>
                    <h2 class="fw-bold text-danger mb-0">{{ \App\Models\Peminjaman::where('statusPeminjaman', 'Dipinjam')->where('tanggalPengembalian', '<', now())->count() }}</h2>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-4 px-1 text-secondary">Menu Utama</h5>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card card-menu shadow-sm h-100 p-4">
                    <div class="card-body text-center">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-book fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Data Buku</h5>
                        <p class="text-muted small mb-4">Kelola informasi buku, stok, dan kategori secara terpusat.</p>
                        <a href="{{ route('buku.index') }}" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow">
                            Buka Katalog
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-menu shadow-sm h-100 p-4">
                    <div class="card-body text-center">
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="bi bi-printer fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Laporan & Denda</h5>
                        <p class="text-muted small mb-4">Konfirmasi pengembalian, cetak laporan, dan pantau denda.</p>
                        <a href="{{ route('laporan.index') }}" class="btn btn-success text-white w-100 rounded-pill fw-bold py-2 shadow">
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>

            @if(Auth::user()->role === 'administrator')
            <div class="col-md-4">
                <div class="card card-menu shadow-sm h-100 p-4">
                    <div class="card-body text-center">
                        <div class="icon-box bg-dark bg-opacity-10 text-dark">
                            <i class="bi bi-person-gear fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Registrasi Petugas</h5>
                        <p class="text-muted small mb-4">Tambahkan akun administrator atau petugas baru ke sistem.</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-dark w-100 rounded-pill fw-bold py-2 shadow">
                            Tambah Petugas
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="mt-5 text-center pb-5">
            <div class="d-inline-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm border border-light">
                <span class="small text-muted fw-semibold">Sistem Terhubung • Versi 1.0.2</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>