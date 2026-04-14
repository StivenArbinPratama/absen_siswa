<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis'; // Nama tabel di database

    protected $fillable = [
        'judul_id',
        'tanggal',
        'kehadiran',
    ];

    // Relasi: Absensi ini milik seorang Siswa (Buku)
    public function siswa()
    {
        return $this->belongsTo(Buku::class, 'siswa_id');
    }
}
