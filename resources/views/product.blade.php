@extends('layouts.main')

@section('content')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirup Yogas - Katalog Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/css/product.css">

    <body>
        <!-- Header -->
        <div class="header">

        </div>

        <div class="banner">
            <div class="banner-image">
                <img src="img/banner-collection.png" alt="Koleksi Sirup Yogas">
            </div>
            <div class="banner-text">
                <h1>Sirup Yogas</h1>
            </div>
        </div>

        <div class="container">
            <div class="section-header">
                <h2>PRODUK KAMI</h2>
              <form action="{{ route('product') }}" method="GET" class="search-box">
    <input type="text" name="search" id="searchInput" placeholder="Cari varian sirup..." value="{{ request('search') }}">
    
    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
</form>
            </div>

            <div class="product-grid" id="productGrid">
                @foreach ($products as $product)
                    @php
                        $gambarPilihan = rand(0, 1) == 0 ? $product->gambar_kaca : $product->gambar_plastik;
                    @endphp
                    <div class="product-card">
                        <div class="card-image">
                            <img src="{{ asset('img/' . $gambarPilihan) }}" alt="{{ $product->nama }}">
                        </div>

                        <div class="card-body">
                            <p class="vol">{{ $product->ml }}ml</p>

                            <h3 class="name">{{ $product->nama }}</h3>

                            <div class="card-footer">
                                <span class="price">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </span>

                                <a href="{{ route('detail', $product->id) }}" class="btn-beli"
                                    style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Beli</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{-- Tombol Prev --}}
                <a href="?page={{ ($page > 1) ? $page - 1 : 1 }}" class="prev">&lt;</a>

                {{-- Nomor Halaman --}}
                @for ($i = 1; $i <= $pages; $i++)
                    <a href="?page={{ $i }}" class="{{ ($page == $i) ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- Tombol Next --}}
                <a href="?page={{ ($page < $pages) ? $page + 1 : $pages }}" class="next">&gt;</a>
            </div>


<script>
    // Cek jika ada parameter 'search' di URL
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('search')) {
        // Deteksi jika user melakukan refresh (Navigation Type: Reload)
        if (performance.navigation.type === 1) {
            // Arahkan ke halaman produk bersih tanpa parameter search
            window.location.href = window.location.origin + window.location.pathname;
        }
    }
</script>


    </body>

    </html>
@endsection