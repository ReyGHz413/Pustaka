<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';
    protected $primaryKey = 'peminjamanID'; // Sesuai SQL

    protected $fillable = [
        'userID',
        'bukuID',
        'tanggalPeminjaman',
        'tanggalPengembalian',
        'statusPeminjaman',
    ];

    // Relasi: Peminjaman dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    // Relasi: Peminjaman merujuk ke satu Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'bukuID', 'bukuID');
    }
}