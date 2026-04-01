<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        
        /* Pengaturan Cetak */
        @media print {
            .no-print { display: none !important; }
            .card { border: none !important; box-shadow: none !important; }
            body { background-color: white !important; padding: 0; }
            .container { width: 100% !important; max-width: 100% !important; }
            .table { border: 1px solid #dee2e6 !important; }
            .table thead { background-color: #f8f9fa !important; color: black !important; }
        }

        .stat-card { 
            border-radius: 16px; 
            border: none; 
            transition: all 0.3s ease;
        }
        .table-container {
            border-radius: 15px;
            overflow: hidden;
            background: white;
        }
        .badge-status {
            font-size: 0.75rem;
            padding: 0.5em 1em;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm no-print mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-arrow-left-circle me-2"></i> Dashboard
            </a>
            <span class="navbar-text text-white-50 d-none d-md-block">
                Laporan Peminjaman Buku
            </span>
        </div>
    </nav>

    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">LAPORAN PEMINJAMAN BUKU</h2>
            <h5 class="text-primary fw-semibold">Pustaka Digital</h5>
            <p class="text-muted small">Jl. Perpustakaan No. 1, Kota Digital — Telp: (021) 123456</p>
            <hr class="border-secondary opacity-25">
        </div>

        <div class="row mb-4 g-3 no-print">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-white border-start border-primary border-5">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small fw-bold mb-1">TOTAL TRANSAKSI</p>
                                <h3 class="fw-bold mb-0 text-primary">{{ count($peminjaman ?? []) }}</h3>
                            </div>
                            <i class="bi bi-journal-check fs-1 text-primary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-white border-start border-warning border-5">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small fw-bold mb-1">SEDANG DIPINJAM</p>
                                <h3 class="fw-bold mb-0 text-warning">{{ $peminjaman->where('statusPeminjaman', '!=', 'kembali')->count() }}</h3>
                            </div>
                            <i class="bi bi-hourglass-split fs-1 text-warning opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-white border-start border-danger border-5">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small fw-bold mb-1">TOTAL DENDA</p>
                                @php
                                    $totalDenda = 0;
                                    foreach($peminjaman ?? [] as $p) {
                                        if($p->statusPeminjaman != 'kembali') {
                                            $diff = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($p->tanggalPengembalian), false);
                                            if($diff < 0) $totalDenda += abs($diff) * 1000;
                                        }
                                    }
                                @endphp
                                <h3 class="fw-bold mb-0 text-danger">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
                            </div>
                            <i class="bi bi-cash-coin fs-1 text-danger opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 no-print" style="border-radius: 15px;">
            <div class="card-body p-4">
                <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Rentang Tanggal</label>
                        <div class="input-group">
                            <input type="date" name="tgl_awal" class="form-control border-0 bg-light" value="{{ request('tgl_awal') }}">
                            <span class="input-group-text bg-light border-0">s/d</span>
                            <input type="date" name="tgl_akhir" class="form-control border-0 bg-light" value="{{ request('tgl_akhir') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm rounded-pill">
                            <i class="bi bi-funnel-fill me-1"></i> Filter Data
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button type="button" onclick="window.print()" class="btn btn-danger w-100 fw-bold shadow-sm rounded-pill">
                            <i class="bi bi-printer-fill me-1"></i> Cetak PDF/Laporan
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary w-100 fw-bold rounded-pill">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-container shadow-sm border">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-uppercase" style="font-size: 0.75rem;">
                        <tr>
                            <th class="ps-3 py-3">No</th>
                            <th>Data Peminjam</th>
                            <th>Judul Buku</th>
                            <th class="text-center">Pinjam</th>
                            <th class="text-center">Kembali</th>
                            <th class="text-center">Denda</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-3 no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($peminjaman ?? [] as $key => $item)
                        @php
                            $deadline = \Carbon\Carbon::parse($item->tanggalPengembalian);
                            $terlambat = \Carbon\Carbon::now()->diffInDays($deadline, false);
                            $nominalDenda = ($item->statusPeminjaman != 'kembali' && $terlambat < 0) ? abs($terlambat) * 1000 : 0;
                        @endphp
                        <tr>
                            <td class="ps-3 text-muted">{{ $key + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->user->namaLengkap }}</div>
                                <small class="text-muted">{{ $item->user->email }}</small>
                            </td>
                            <td>
                                <span class="fw-semibold text-primary">{{ $item->buku->judul }}</span>
                            </td>
                            <td class="text-center small">{{ \Carbon\Carbon::parse($item->tanggalPeminjaman)->format('d/m/Y') }}</td>
                            <td class="text-center small">{{ $deadline->format('d/m/Y') }}</td>
                            <td class="text-center fw-bold {{ $nominalDenda > 0 ? 'text-danger' : 'text-muted' }}">
                                {{ $nominalDenda > 0 ? 'Rp '.number_format($nominalDenda,0,',','.') : '-' }}
                            </td>
                            <td class="text-center">
                                @if($item->statusPeminjaman == 'kembali')
                                    <span class="badge bg-success-subtle text-success border border-success rounded-pill badge-status">Selesai</span>
                                @elseif($terlambat < 0)
                                    <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill badge-status">Terlambat</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill badge-status">Berjalan</span>
                                @endif
                            </td>
                            <td class="text-center pe-3 no-print">
                                @if($item->statusPeminjaman != 'kembali')
                                <form action="{{ route('peminjaman.update', $item->peminjamanID) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="statusPeminjaman" value="kembali">
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                        Selesaikan
                                    </button>
                                </form>
                                @else
                                <i class="bi bi-check-all text-success fs-5"></i>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <span class="text-muted">Tidak ada data transaksi ditemukan untuk periode ini.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-5 d-none d-print-flex">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-1">Dicetak pada: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
                <p class="mb-5 pb-4">Petugas Perpustakaan,</p>
                <h6 class="fw-bold text-decoration-underline mb-0">{{ Auth::user()->namaLengkap }}</h6>
                <p class="small text-muted">NIP. ————————</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>