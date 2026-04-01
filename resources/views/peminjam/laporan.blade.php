<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjaman - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --success: #2ec4b6;
            --warning: #ff9f1c;
            --danger: #e71d36;
            --bg-light: #f8f9fa;
        }
        body { background-color: var(--bg-light); font-family: 'Plus Jakarta Sans', sans-serif; color: #2b2d42; }
        
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        
        .breadcrumb-item a { color: var(--primary); text-decoration: none; font-weight: 600; }
        
        .table thead th { 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            font-weight: 700;
            color: #94a3b8;
            background-color: #fcfcfd;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.5rem 1rem;
        }

        .table tbody td { padding: 1.2rem 1rem; border-bottom: 1px solid #f1f5f9; }

        .book-icon {
            width: 45px;
            height: 45px;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .badge-dipinjam { background: rgba(255, 159, 28, 0.1); color: var(--warning); border: 1px solid rgba(255, 159, 28, 0.2); }
        .badge-kembali { background: rgba(46, 196, 182, 0.1); color: var(--success); border: 1px solid rgba(46, 196, 182, 0.2); }
        .badge-terlambat { background: rgba(231, 29, 54, 0.1); color: var(--danger); border: 1px solid rgba(231, 29, 54, 0.2); }

        .btn-back {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-back:hover { background: #f8f9fa; transform: translateX(-5px); }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('peminjam.dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active fw-bold" aria-current="page">Riwayat Peminjaman</li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0">Laporan Aktivitas Saya 📖</h3>
            </div>
            <a href="{{ route('peminjam.dashboard') }}" class="btn btn-back px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
            </a>
        </div>

        <div class="row g-4">
            <div class="col-12 mb-2">
                <div class="card p-4 bg-primary text-white shadow-lg overflow-hidden position-relative">
                    <div class="row align-items-center position-relative" style="z-index: 2;">
                        <div class="col-md-8">
                            <h5 class="fw-bold opacity-75">Statistik Peminjaman</h5>
                            <p class="mb-0">Kamu telah meminjam sebanyak <strong>{{ count($peminjaman) }} buku</strong> di perpustakaan digital kami.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <i class="bi bi-graph-up-arrow fs-1 opacity-25"></i>
                        </div>
                    </div>
                    <div class="position-absolute bg-white opacity-10 rounded-circle" style="width: 200px; height: 200px; bottom: -100px; right: -50px;"></div>
                </div>
            </div>

            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 py-4 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Daftar Pinjaman</h5>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-pill px-3 fw-600" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-filter me-1"></i> Filter Status
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                    <li><a class="dropdown-item small fw-bold" href="#">Semua</a></li>
                                    <li><a class="dropdown-item small fw-bold text-warning" href="#">Sedang Dipinjam</a></li>
                                    <li><a class="dropdown-item small fw-bold text-success" href="#">Sudah Kembali</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Detail Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Jatuh Tempo</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjaman ?? [] as $key => $item)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="text-muted small fw-bold">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="book-icon me-3">
                                                    <i class="bi bi-bookmark-fill"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $item->buku->judul }}</div>
                                                    <div class="text-muted" style="font-size: 0.65rem;">ID PINJAM: <span class="text-primary fw-bold">#{{ $item->peminjamanID }}</span></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small fw-600 text-dark">{{ \Carbon\Carbon::parse($item->tanggalPeminjaman)->translatedFormat('d M Y') }}</div>
                                            <div class="text-muted" style="font-size: 0.65rem;">Jam: {{ \Carbon\Carbon::parse($item->tanggalPeminjaman)->format('H:i') }} WIB</div>
                                        </td>
                                        <td>
                                            <div class="small fw-600 text-dark">{{ \Carbon\Carbon::parse($item->tanggalPengembalian)->translatedFormat('d M Y') }}</div>
                                            <div class="text-muted" style="font-size: 0.65rem;">Sisa Waktu: 
                                                @php
                                                    $deadline = \Carbon\Carbon::parse($item->tanggalPengembalian);
                                                    $hariIni = \Carbon\Carbon::now();
                                                    echo $hariIni->diffInDays($deadline, false) > 0 
                                                        ? $hariIni->diffInDays($deadline) . " Hari lagi" 
                                                        : "Waktu habis";
                                                @endphp
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $terlambat = ($item->statusPeminjaman != 'kembali' && $hariIni->gt($deadline));
                                            @endphp

                                            @if($item->statusPeminjaman == 'kembali')
                                                <span class="status-badge badge-kembali">
                                                    <i class="bi bi-check2-all me-1"></i> DIKEMBALIKAN
                                                </span>
                                            @elseif($terlambat)
                                                <span class="status-badge badge-terlambat">
                                                    <i class="bi bi-exclamation-octagon-fill me-1"></i> TERLAMBAT
                                                </span>
                                                <div class="text-danger mt-1 fw-bold" style="font-size: 0.6rem;">+{{ $hariIni->diffInDays($deadline) }} Hari</div>
                                            @else
                                                <span class="status-badge badge-dipinjam">
                                                    <i class="bi bi-clock-history me-1"></i> DIPINJAM
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="py-5">
                                                <img src="https://illustrations.popsy.co/blue/graphic-design.svg" alt="empty" style="width: 180px;" class="mb-4 opacity-75">
                                                <h5 class="text-muted fw-bold">Belum ada aktivitas pinjam.</h5>
                                                <p class="text-muted small">Mulai jelajahi katalog dan pinjam buku pertamamu sekarang!</p>
                                                <a href="{{ route('peminjam.dashboard') }}" class="btn btn-primary rounded-pill px-4 mt-2 shadow-sm">Cari Buku</a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-4 text-center">
                        <p class="text-muted small mb-0">Menampilkan {{ count($peminjaman) }} catatan peminjaman terbaru.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-3">
                <div class="card bg-warning bg-opacity-10 border border-warning border-opacity-25 p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning text-white p-3 rounded-circle me-3">
                            <i class="bi bi-info-lg fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Ketentuan Pengembalian</h6>
                            <p class="mb-0 text-muted small">Harap mengembalikan buku sebelum jatuh tempo untuk menghindari denda atau penangguhan akun. Hubungi petugas jika ingin memperpanjang durasi pinjam.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>