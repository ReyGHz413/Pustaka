<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriBuku extends Model
{
    use HasFactory;

    protected $table = 'kategoribukus';
    protected $primaryKey = 'kategoriID'; // Sesuai SQL

    protected $fillable = [
        'namaKategori',
    ];

    // Relasi: Satu kategori bisa punya banyak buku
    public function bukus()
    {
        return $this->hasMany(Buku::class, 'kategoriID', 'kategoriID');
    }
}