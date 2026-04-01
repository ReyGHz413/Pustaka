<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --bg-light: #f8f9fa;
        }
        body { background-color: var(--bg-light); font-family: 'Plus Jakarta Sans', sans-serif; color: #2b2d42; }
        
        /* Sidebar Styling */
        .sidebar { min-height: 100vh; background: #fff; border-right: 1px solid rgba(0,0,0,0.05); position: sticky; top: 0; }
        .nav-link { color: #8d99ae; font-weight: 600; padding: 12px 20px; border-radius: 12px; margin-bottom: 8px; transition: all 0.3s; }
        .nav-link:hover { background: #f0f3ff; color: var(--primary); }
        .nav-link.active { background: var(--primary); color: white !important; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2); }
        
        /* Card & UI Components */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }
        .stat-card { border: none; border-radius: 20px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }

        .card-book { 
            border: none; 
            border-radius: 20px; 
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: #fff;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .card-book:hover { 
            transform: scale(1.03); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important; 
        }
        .book-img-placeholder {
            height: 160px;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary);
            opacity: 0.7;
        }
        
        .category-pill {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            background: #fff;
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .category-pill.active, .category-pill:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .btn-pinjam {
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-weight: 700;
            padding: 10px 20px;
            border: none;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-4">
            <div class="d-flex align-items-center mb-5">
                <div class="bg-primary p-2 rounded-3 me-2 shadow-sm">
                    <i class="bi bi-book-half text-white fs-4"></i>
                </div>
                <span class="h5 fw-bold mb-0">Pustaka<span class="text-primary">Digi</span></span>
            </div>
            
            <div class="mb-4">
                <small class="text-uppercase fw-bold text-muted mb-3 d-block" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</small>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('peminjam.dashboard') }}">
                            <i class="bi bi-grid-fill me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.laporan') }}">
                            <i class="bi bi-clock-history me-2"></i> Riwayat Pinjam
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.koleksi') }}">
                            <i class="bi bi-bookmark-star me-2"></i> Koleksi Saya
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light text-danger w-100 rounded-3 py-2 fw-bold">
                        <i class="bi bi-box-arrow-left me-2"></i> Keluar
                    </button>
                </form>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-5 py-4">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold mb-0">Halo, {{ explode(' ', Auth::user()->namaLengkap)[0] }}! 👋</h2>
                    <p class="text-muted mb-0 small">Mau baca buku apa hari ini?</p>
                </div>
                <div class="d-flex align-items-center bg-white p-2 rounded-pill shadow-sm border px-3">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold small">{{ Auth::user()->namaLengkap }}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Peminjam</div>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->namaLengkap }}&background=4361ee&color=fff" class="rounded-circle" width="40" alt="avatar">
                </div>
            </div>

            <div class="welcome-banner p-4 p-md-5 mb-5 shadow text-white">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <span class="badge bg-white bg-opacity-25 mb-3 px-3 py-2 rounded-pill">E-Library v2.0</span>
                        <h1 class="fw-bold mb-3">Temukan Ribuan Referensi Berkualitas</h1>
                        <p class="opacity-75 mb-4">Akses ilmu pengetahuan tanpa batas, kapan saja dan di mana saja hanya dengan satu klik.</p>
                        <form action="{{ route('peminjam.dashboard') }}" method="GET" class="d-flex bg-white p-2 rounded-4 shadow-lg">
                            <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="Cari judul buku atau penulis..." value="{{ request('search') }}">
                            <button class="btn btn-primary rounded-3 px-4 fw-bold">Cari</button>
                        </form>
                    </div>
                    <div class="col-md-5 d-none d-md-block text-center">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/man-reading-book-illustration-download-in-svg-png-gif-file-formats--person-learning-knowledge-education-pack-school-delivery-illustrations-5211181.png" alt="Reading" style="height: 220px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));">
                    </div>
                </div>
            </div>

            <div class="row mb-5 g-4">
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-4 bg-white border-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small fw-bold mb-1">TOTAL KOLEKSI</p>
                                <h3 class="fw-bold mb-0">{{ $totalBuku ?? 0 }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                                <i class="bi bi-book fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-4 bg-white border-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small fw-bold mb-1">SEDANG DIPINJAM</p>
                                <h3 class="fw-bold mb-0">{{ $pinjamanSaya ?? 0 }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded-4 text-warning">
                                <i class="bi bi-hourglass-split fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold mb-3">Kategori Terpopuler</h5>
                <div class="d-flex gap-2 overflow-auto pb-2" style="scrollbar-width: none;">
                    <a href="{{ route('peminjam.dashboard') }}" class="category-pill {{ !request('kategori') ? 'active' : '' }}">Semua Buku</a>
                    @foreach($kategoris as $kat)
                        <a href="{{ route('peminjam.dashboard', ['kategori' => $kat->kategoriID]) }}" 
                           class="category-pill {{ request('kategori') == $kat->kategoriID ? 'active' : '' }}">
                           {{ $kat->namaKategori }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4 mb-5">
                @forelse($buku as $item)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card h-100 card-book shadow-sm">
                        <div class="book-img-placeholder">
                            <i class="bi bi-journal-richtext"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" style="font-size: 0.65rem;">
                                    {{ $item->kategori->namaKategori ?? 'Umum' }}
                                </span>
                                <span class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-calendar"></i> {{ $item->tahunTerbit }}</span>
                            </div>
                            <h6 class="fw-bold text-dark text-truncate mb-1">{{ $item->judul }}</h6>
                            <p class="text-muted small mb-auto">Oleh: {{ $item->penulis }}</p>
                            
                            <div class="mt-4">
                                <button type="button" class="btn btn-pinjam shadow-sm" data-bs-toggle="modal" data-bs-target="#confirmPinjam{{ $item->bukuID }}">
                                    Pinjam Buku
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="confirmPinjam{{ $item->bukuID }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow-lg p-3">
                            <div class="modal-body text-center">
                                <div class="bg-primary bg-opacity-10 text-primary d-inline-block p-4 rounded-circle mb-4">
                                    <i class="bi bi-question-lg display-4"></i>
                                </div>
                                <h4 class="fw-bold mb-3">Konfirmasi Peminjaman</h4>
                                <p class="text-muted px-4">Anda akan meminjam buku <strong>"{{ $item->judul }}"</strong>. Pastikan untuk mengembalikan tepat waktu.</p>
                                <div class="d-flex gap-3 mt-4">
                                    <button type="button" class="btn btn-light w-100 rounded-3 py-2 fw-bold" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('peminjam.store_pinjam') }}" method="POST" class="w-100">
                                        @csrf
                                        <input type="hidden" name="bukuID" value="{{ $item->bukuID }}">
                                        <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow">Ya, Pinjam</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/no-data-found-illustration-download-in-svg-png-gif-file-formats--empty-state-search-not-result-pack-business-illustrations-4421467.png" alt="Empty" style="width: 250px;" class="mb-4">
                    <h5 class="text-muted fw-bold">Wah, buku yang kamu cari belum ada nih...</h5>
                    <a href="{{ route('peminjam.dashboard') }}" class="btn btn-primary rounded-pill mt-3 px-4">Tampilkan Semua Buku</a>
                </div>
                @endforelse
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>