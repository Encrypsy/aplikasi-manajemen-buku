<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'pengarang',
        'tahun_terbit'
    ];

    public function kategori() {
        return $this->belongsTo(Kategori::class);
    }

    public function penerbit() {
        return $this->belongsTo(Penerbit::class);
    }
}
