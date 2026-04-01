<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    /**
     * TAMPILAN UNTUK ADMIN & PETUGAS
     */
    public function index(Request $request)
    {
        // Proteksi: Hanya admin/petugas yang boleh buka halaman ini
        if (Auth::user()->role === 'peminjam') {
            return redirect()->route('peminjam.dashboard');
        }

        $query = Buku::with('kategori');

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategoriID', $request->kategori);
        }

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('penulis', 'like', "%$search%")
                  ->orWhere('penerbit', 'like', "%$search%");
            });
        }

        $bukus = $query->latest()->get();
        $kategoris = KategoriBuku::all(); 
        
        return view('buku.index', compact('bukus', 'kategoris'));
    }

    /**
     * TAMBAH BUKU
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'penulis'     => 'required|string|max:255',
            'penerbit'    => 'required|string|max:255',
            'tahunTerbit' => 'required|integer|min:1900|max:'.(date('Y')+1),
            'kategoriID'  => 'required|exists:kategoribukus,kategoriID'
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * UPDATE BUKU
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'penulis'     => 'required|string|max:255',
            'penerbit'    => 'required|string|max:255',
            'tahunTerbit' => 'required|integer|min:1900|max:'.(date('Y')+1),
            'kategoriID'  => 'required|exists:kategoribukus,kategoriID'
        ]);

        $buku = Buku::where('bukuID', $id)->firstOrFail();
        $buku->update($request->all());

        return redirect()->back()->with('success', 'Informasi buku berhasil diperbarui!');
    }

    /**
     * TAMPILAN DASHBOARD PEMINJAM
     */
    public function daftarBukuPeminjam(Request $request)
    {
        if (Auth::user()->role !== 'peminjam') {
            return redirect()->route('admin.dashboard');
        }

        $query = Buku::with('kategori');

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategoriID', $request->kategori);
        }

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('penulis', 'like', "%$search%");
            });
        }

        // Gunakan variabel $buku (tanpa 's') agar cocok dengan @forelse($buku as $item) di Blade lo
        $buku = $query->latest()->get();
        $kategoris = KategoriBuku::all();

        // Statistik untuk widget dashboard
        $totalBuku = Buku::count();
        $pinjamanSaya = Peminjaman::where('userID', Auth::user()->userID)
                                   ->where('statusPeminjaman', 'dipinjam')
                                   ->count();

        return view('peminjam.dashboard', compact('buku', 'kategoris', 'totalBuku', 'pinjamanSaya'));
    }

    /**
     * PROSES PINJAM BUKU
     */
    public function pinjamBuku(Request $request)
    {
        $request->validate([
            'bukuID' => 'required|exists:bukus,bukuID',
        ]);

        // Cek apakah sedang meminjam buku yang sama dan belum dikembalikan
        $exists = Peminjaman::where('userID', Auth::user()->userID)
                            ->where('bukuID', $request->bukuID)
                            ->whereIn('statusPeminjaman', ['dipinjam', 'diajukan'])
                            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu masih meminjam buku ini!');
        }

        Peminjaman::create([
            'userID'            => Auth::user()->userID,
            'bukuID'            => $request->bukuID,
            'tanggalPeminjaman' => now(),
            'tanggalPengembalian' => now()->addDays(7), // Otomatis 7 hari
            'statusPeminjaman'  => 'dipinjam',
        ]);

        return back()->with('success', 'Buku berhasil dipinjam! Cek menu Riwayat.');
    }

    /**
     * TAMBAH KATEGORI (Hanya Admin/Petugas)
     */
    public function storeKategori(Request $request)
    {
        $request->validate([
            'namaKategori' => 'required|unique:kategoribukus,namaKategori'
        ]);

        KategoriBuku::create($request->all());

        return back()->with('success', 'Kategori baru ditambahkan!');
    }

    /**
     * HAPUS BUKU
     */
    public function destroy($id)
    {
        $buku = Buku::where('bukuID', $id)->firstOrFail();
        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }
}