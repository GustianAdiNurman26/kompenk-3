<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi (Mass Assignment)
    protected $guarded = [];

    /**
     * Relasi ke tabel User
     * Setiap peminjaman dimiliki oleh satu User (Mahasiswa)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke tabel Item
     * Setiap peminjaman berhubungan dengan satu Barang (Item)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
