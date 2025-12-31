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

public function search(Request $request)
{
    // Mengambil keyword dari input 'search'
    $search = $request->input('search');

    // Query ke database
    $products = Product::when($search, function ($query, $search) {
        return $query->where('nama', 'like', '%' . $search . '%');
    })->get();

    return view('product', compact('products'));
}


public function allproduct(Request $request)
{
    $limit = 12;
    // Jika user refresh ke URL utama (tanpa ?search=...), ini akan null
    $search = $request->input('search'); 

    $query = \App\Models\Product::query();

    if ($search) {
        $query->where('nama', 'like', '%' . $search . '%');
    }

    $query->orderBy('id', 'asc');

    $total = $query->count();
    $pages = ceil($total / $limit);
    
    $page = $request->get('page', 1);
    $offset = ($page - 1) * $limit;
    $products = $query->skip($offset)->take($limit)->get();

    return view('product', compact('products', 'pages', 'page', 'search'));
}

// Menampilkan halaman Home dengan data Botol Kaca



}