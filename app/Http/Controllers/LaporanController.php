<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan peminjaman (Bisa diakses Admin, Petugas, & Peminjam).
     */
    public function index(Request $request)
    {
        $tglAwal = $request->tgl_awal;
        $tglAkhir = $request->tgl_akhir;

        // Eager loading relasi user dan buku untuk menghindari N+1 query
        $query = Peminjaman::with(['user', 'buku']);

        // --- Logika Filter Berdasarkan Role ---
        if (Auth::user()->role === 'peminjam') {
            // Peminjam hanya bisa melihat riwayat miliknya sendiri
            $query->where('userID', Auth::user()->userID);
        }

        // --- Logika Filter Tanggal ---
        if ($tglAwal && $tglAkhir) {
            $query->whereBetween('tanggalPeminjaman', [
                Carbon::parse($tglAwal)->startOfDay(), 
                Carbon::parse($tglAkhir)->endOfDay()
            ]);
        }

        // Ambil data terbaru berdasarkan ID atau tanggal
        $peminjaman = $query->latest('peminjamanID')->get();

        // --- Return View Berdasarkan Role ---
        if (Auth::user()->role === 'peminjam') {
            return view('peminjam.laporan', compact('peminjaman'));
        }

        // View untuk Admin/Petugas
        return view('admin.laporan', compact('peminjaman'));
    }

    /**
     * Fungsi update status (Saat Admin/Petugas konfirmasi buku kembali)
     */
    public function updateStatus($id)
    {
        // Proteksi: Hanya Admin atau Petugas yang boleh update status
        if (Auth::user()->role === 'peminjam') {
            return back()->with('error', 'Anda tidak memiliki akses untuk aksi ini.');
        }

        $data = Peminjaman::where('peminjamanID', $id)->firstOrFail();
        
        // Sesuaikan value 'kembali' dengan pengecekan @if di view blade Anda
        $data->update([
            'statusPeminjaman' => 'kembali', 
            'tanggalPengembalian' => now() 
        ]);

        return back()->with('success', 'Buku telah berhasil dikembalikan!');
    }

    /**
     * Fungsi cetak laporan (Hanya untuk Admin/Petugas).
     */
    public function cetak(Request $request)
    {
        // Proteksi tambahan agar peminjam tidak bisa tembak URL cetak
        if (Auth::user()->role === 'peminjam') {
            return redirect()->route('peminjam.dashboard');
        }

        $query = Peminjaman::with(['user', 'buku']);

        if ($request->tgl_awal && $request->tgl_akhir) {
            $query->whereBetween('tanggalPeminjaman', [
                Carbon::parse($request->tgl_awal)->startOfDay(), 
                Carbon::parse($request->tgl_akhir)->endOfDay()
            ]);
        }

        $peminjaman = $query->get();

        return view('admin.laporan_print', compact('peminjaman'));
    }
}