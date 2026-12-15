<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'kategori_id', 'penerbit_id'];

    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'kategori_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(penerbit::class, 'penerbit_id');
    }
}
