<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <--- BARIS INI WAJIB ADA

class ProductController extends Controller
{
    // public function index()
    // {
    //     // Mengambil semua data dari tabel products
    //     $products = Product::all(); 
        
    //     // Mengirim ke view home.blade.php
    //     return view('home', compact('products'));
    // }
    
public function show($id) 
{
    // 1. Ambil data produk utama (untuk Hero)
    $product = Product::findOrFail($id);

    // 2. Ambil maksimal 4 data Botol Kaca
    $productsKaca = Product::whereNotNull('gambar_kaca')
                            ->where('gambar_kaca', '!=', '')
                            ->take(4) // Batasi maksimal 4 data
                            ->get();

    // 3. Ambil maksimal 4 data Botol Plastik
    $productsPlastik = Product::whereNotNull('gambar_plastik')
                               ->where('gambar_plastik', '!=', '')
                               ->take(4) // Batasi maksimal 4 data
                               ->get();

    return view('detail', compact('product', 'productsKaca', 'productsPlastik'));
}

    public function index() {
    $products = \App\Models\Product::all();
    return view('home', compact('products'));
}


public function allproduct(Request $request)
{
    $limit = 12;
    $page = $request->get('page', 1);
    $offset = ($page - 1) * $limit;

    // Ambil total produk untuk menghitung jumlah halaman
    $total = \App\Models\Product::count();
    $pages = ceil($total / $limit);

    // Ambil data produk spesifik halaman tersebut
    $products = \App\Models\Product::skip($offset)->take($limit)->get();

    return view('product', compact('products', 'pages', 'page'));
}

// Menampilkan halaman Home dengan data Botol Kaca



}