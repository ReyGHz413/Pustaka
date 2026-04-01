<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'bukuID'; // Sesuai SQL

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahunTerbit',
        'kategoriID',
    ];

    // Relasi: Buku termasuk dalam satu kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategoriID', 'kategoriID');
    }

    // Relasi: Buku bisa dipinjam berkali-kali
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'bukuID', 'bukuID');
    }
}