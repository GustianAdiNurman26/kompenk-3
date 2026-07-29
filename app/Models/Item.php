<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi (Mass Assignment)
    protected $guarded = [];

    /**
     * Relasi ke tabel Borrowing (Peminjaman)
     * Satu barang (Item) bisa memiliki banyak riwayat peminjaman (Borrowings)
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
