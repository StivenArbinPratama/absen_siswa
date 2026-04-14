<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class buku extends Model
{
    // Pastikan SEMUA kolom yang ada di form ada di sini
    protected $fillable = [
        'judul',
        'pengarang',
        'tahun_terbit',
        'kategori_id',
        'penerbit_id',
    ];

    // Jika kamu ingin bebas (semua boleh masuk), gunakan ini saja:
    // protected $guarded = [];

    public function kategori(): BelongsTo {
        return $this->belongsTo(kategori::class);
    }

    public function penerbit(): BelongsTo {
        return $this->belongsTo(penerbit::class);
    }
    public function histories()
    {
        return $this->hasMany(History::class, 'judul', 'judul')->latest();
    }

}