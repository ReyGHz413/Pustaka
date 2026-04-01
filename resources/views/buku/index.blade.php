<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .navbar { background: #212529 !important; }
        .search-container { border-radius: 20px; background: white; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .table-card { border-radius: 20px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .btn-action { width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; transition: all 0.2s; }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
        .badge-kategori { font-size: 0.75rem; letter-spacing: 0.02em; font-weight: 600; }
        .book-title { color: #1e293b; transition: color 0.2s; }
        .book-title:hover { color: #0d6efd; }
        .modal-content { border-radius: 25px; border: none; }
        .form-control, .form-select { border-radius: 12px; padding: 10px 15px; border: 2px solid #f1f5f9; background-color: #f1f5f9; }
        .form-control:focus { background-color: #fff; border-color: #0d6efd; box-shadow: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3 mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <i class="bi bi-book-half text-primary me-2 fs-4"></i> Pustaka<span class="text-primary">Digital</span>
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-white-50 me-3 small d-none d-md-block">Halo, {{ Auth::user()->namaLengkap }}</span>
                <a href="{{ Auth::user()->role == 'peminjam' ? route('peminjam.dashboard') : route('admin.dashboard') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-house-door me-1"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 py-3 alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                    <div><strong>Berhasil!</strong> {{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row align-items-center mb-4">
            <div class="col-md-6 text-center text-md-start">
                <h2 class="fw-bold text-dark mb-1">Koleksi Buku Utama</h2>
                <p class="text-muted small mb-0">Kelola informasi buku dan stok perpustakaan dalam satu tempat.</p>
            </div>
            @if(Auth::user()->role !== 'peminjam')
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <button class="btn btn-outline-primary rounded-pill px-3 me-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                    <i class="bi bi-tags-fill me-1"></i> + Kategori
                </button>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                </button>
            </div>
            @endif
        </div>

        <div class="card search-container p-3 mb-4">
            <form action="{{ route('buku.index') }}" method="GET" class="row g-2">
                <div class="col-md-5">
                    <div class="input-group bg-light rounded-pill px-3">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="Cari judul, penulis..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select border-0 bg-light rounded-pill text-muted" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->kategoriID }}" {{ request('kategori') == $kat->kategoriID ? 'selected' : '' }}>{{ $kat->namaKategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold">Filter</button>
                    @if(request('search') || request('kategori'))
                        <a href="{{ route('buku.index') }}" class="btn btn-light border rounded-circle" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card table-card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-primary text-white border-0">
                        <tr>
                            <th class="ps-4 py-3 fw-semibold">NO</th>
                            <th class="fw-semibold">INFO BUKU</th>
                            <th class="fw-semibold">KATEGORI</th>
                            <th class="fw-semibold">PENERBIT</th>
                            <th class="fw-semibold text-center">TAHUN</th>
                            <th class="fw-semibold text-center pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($bukus as $index => $buku)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                            <td>
                                <a href="#" class="text-decoration-none book-title fw-bold d-block">{{ $buku->judul }}</a>
                                <small class="text-muted"><i class="bi bi-person-fill"></i> {{ $buku->penulis }}</small>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 badge-kategori">
                                    {{ $buku->kategori->namaKategori ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $buku->penerbit }}</td>
                            <td class="text-center small">{{ $buku->tahunTerbit }}</td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    @if(Auth::user()->role === 'peminjam')
                                        <form action="{{ route('peminjam.store_pinjam') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="bukuID" value="{{ $buku->bukuID }}">
                                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill fw-bold shadow-sm">Pinjam</button>
                                        </form>
                                    @else
                                        <button class="btn-action bg-warning bg-opacity-10 text-warning border-0" data-bs-toggle="modal" data-bs-target="#modalEditBuku{{ $buku->bukuID }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        
                                        <form action="{{ route('buku.destroy', $buku->bukuID) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-action bg-danger bg-opacity-10 text-danger border-0">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEditBuku{{ $buku->bukuID }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content shadow-lg">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Buku</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('buku.update', $buku->bukuID) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Judul Buku</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Penulis</label>
                                                    <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Penerbit</label>
                                                    <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Tahun Terbit</label>
                                                    <input type="number" name="tahunTerbit" class="form-control" value="{{ $buku->tahunTerbit }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Kategori</label>
                                                    <select name="kategoriID" class="form-select">
                                                        @foreach($kategoris as $kat)
                                                            <option value="{{ $kat->kategoriID }}" {{ $buku->kategoriID == $kat->kategoriID ? 'selected' : '' }}>
                                                                {{ $kat->namaKategori }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                            <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm text-white">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3 d-block mx-auto">
                                <span class="text-muted">Data buku tidak ditemukan.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-tags-fill text-primary me-2"></i>Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Kategori</label>
                            <input type="text" name="namaKategori" class="form-control" placeholder="Contoh: Fiksi, Sains, Sejarah" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahBuku" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Koleksi Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul lengkap" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Penulis</label>
                                <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Penerbit</label>
                                <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tahun Terbit</label>
                                <input type="number" name="tahunTerbit" class="form-control" placeholder="Contoh: 2024" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Kategori</label>
                                <select name="kategoriID" class="form-select" required>
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->kategoriID }}">{{ $kat->namaKategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>