<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $table = 'histories';

    protected $fillable = [
        'judul',
        'tgl_proses',
        'kelas_asal',
        'kelas_tujuan',
        'keterangan',
    ];

    /**
     * Relasi ke Model buku berdasarkan kolom 'judul'
     */
    public function buku()
    {
        // Menghubungkan kolom 'judul' di tabel histories dengan 'judul' di tabel bukus
        return $this->belongsTo(buku::class, 'judul', 'judul');
    }
}
