<?php

namespace App\Models; // <--- Pastikan alamat ini benar

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Masukkan kolom agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'nama', 
        'deskripsi', 
        'harga', 
        'ml', 
        'gambar_kaca', 
        'gambar_plastik', 
        'gambar_detail', 
        'bg'
    ];
}