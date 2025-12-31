@extends('layouts.main')

@section('content')

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sirup Yogas - Product Interaction</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/css/detail.css">
    </head>

    <body>

        <div class="split-header-wrapper" id="top-anchor">
            <div class="left-panel" id="hero-left-panel" style="background: {{ $product->bg }};">
                <div class="hero-image-container">
                    <img id="hero-img" src="{{ asset('img/' . $product->gambar_detail) }}" alt="{{ $product->nama }}">
                </div>
            </div>

            <div class="right-panel">
                <div class="hero-content">
                    <span class="brand-subtitle">YOGAS</span>

                    {{-- Menampilkan Nama Produk --}}
                    <h1 class="hero-title" id="hero-title">SIRUP RASA {{ strtoupper($product->nama) }}</h1>

                    {{-- Menampilkan Deskripsi Produk --}}
                    <p class="hero-desc" id="hero-desc">
                        {{ $product->deskripsi }}
                    </p>

                    {{-- Menampilkan Volume (ml) --}}
                    <div class="size-box"><span id="hero-vol">🧴 {{ $product->ml }}ml</span></div>

                    {{-- Menampilkan Harga dengan format Rupiah --}}
                    <div class="hero-price" id="hero-price">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </div>

                    {{-- Link WhatsApp Dinamis sesuai nama produk --}}
                    <a href="https://wa.me/62123456789?text=Halo%20saya%20tertarik%20dengan%20Sirup%20{{ urlencode($product->nama) }}"
                        class="btn-wa" id="hero-btn-wa" target="_blank">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg"
                            style="margin-right:8px;">
                            <path
                                d="M12.031 2C6.508 2 2.016 6.492 2.016 12.015c0 1.767.462 3.497 1.34 5.018L2 22l5.093-1.328c1.476.804 3.166 1.233 4.938 1.233 5.522 0 10.015-4.492 10.015-10.015S17.553 2 12.031 2zm4.984 14.188c-.208.583-1.22 1.066-1.677 1.088-.457.022-1.026.152-3.605-.905-2.58-1.057-4.183-3.673-4.303-3.837-.12-.164-1.025-1.366-1.025-2.606 0-1.24.634-1.85 1.01-2.115.152-.107.35-.152.565-.152.215 0 .43.003.626.012.203.01.472-.075.742.573.284.68.966 2.37.966 2.37.108.217.116.368.01.547-.107.18-.163.29-.322.47-.16.18-.335.402-.477.54-.154.15-.316.314-.136.623.18.31 0.795 1.31 1.71 2.126 1.18 1.05 2.176 1.378 2.49 1.554.315.176.498.156.685-.06.186-.216.795-.926 1.007-1.243.212-.317.423-.264.71-.157.287.107 1.82.86 2.132 1.016.312.156.52.234.596.364.076.13.076.756-.132 1.34z" />
                        </svg>
                        Beli Via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div class="container">

            <h2 class="category-title">Botol Kaca</h2>
            <h2 class="category-title">Botol Kaca</h2>
            <div class="product-grid">
                @foreach ($productsKaca as $prod)
                    <div class="product-card">
                        <div class="card-image">
                            <a href="{{ route('detail', $prod->id) }}">
                                <img src="{{ asset('img/' . $prod->gambar_kaca) }}" alt="{{ $prod->nama }}">
                            </a>
                        </div>

                        <div class="card-body">
                            <p class="vol">{{ $prod->ml }}ml</p>
                            <h3 class="name">{{ $prod->nama }}</h3>

                            <div class="card-footer">
                                <span class="price">Rp {{ number_format($prod->harga, 0, ',', '.') }}</span>
                                <button class="btn-beli btn-update-hero" data-name="{{ $prod->nama }}"
                                    data-img="{{ asset('img/' . $prod->gambar_kaca) }}"
                                    data-price="Rp {{ number_format($prod->harga, 0, ',', '.') }}" data-color="{{ $prod->bg }}"
                                    data-volume="{{ $prod->ml }}ml">
                                    Beli
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <h2 class="category-title">Botol Plastik</h2>
            <div class="product-grid">
                @foreach ($productsPlastik as $prod)
                    <div class="product-card">
                        <div class="card-image {{ $prod->bg }}">
                            <a href="{{ route('detail', $prod->id) }}">
                                <img src="{{ asset('img/' . $prod->gambar_plastik) }}" alt="{{ $prod->nama }}">
                            </a>
                        </div>

                        <div class="card-body">
                            <p class="vol">{{ $prod->ml }}ml</p>
                            <h3 class="name">{{ $prod->nama }}</h3>

                            <div class="card-footer">
                                <span class="price">Rp {{ number_format($prod->harga, 0, ',', '.') }}</span>

                                <button class="btn-beli btn-update-hero" style="border:none; cursor:pointer;"
                                    data-name="{{ $prod->nama }}" data-img="{{ asset('img/' . $prod->gambar_plastik) }}"
                                    data-price="Rp {{ number_format($prod->harga, 0, ',', '.') }}" data-color="{{ $prod->bg }}"
                                    data-volume="{{ $prod->ml }}ml">
                                    Beli
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>



            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // 1. Ambil semua tombol dengan class 'btn-update-hero'
                    const buttons = document.querySelectorAll('.btn-update-hero');

                    // 2. Ambil elemen-elemen di bagian Hero yang akan diubah
                    const heroPanel = document.getElementById('hero-left-panel');
                    const heroImg = document.getElementById('hero-img');
                    const heroTitle = document.getElementById('hero-title');
                    const heroDesc = document.getElementById('hero-desc');
                    const heroPrice = document.getElementById('hero-price');
                    const heroVol = document.getElementById('hero-vol');
                    const heroBtnWa = document.getElementById('hero-btn-wa');

                    // 3. Loop setiap tombol untuk dikasih event 'click'
                    buttons.forEach(button => {
                        button.addEventListener('click', function () {
                            // Ambil data dari atribut tombol (data-...)
                            const name = this.getAttribute('data-name');
                            const img = this.getAttribute('data-img');
                            const price = this.getAttribute('data-price');
                            const color = this.getAttribute('data-color');
                            const volume = this.getAttribute('data-volume');

                            // --- UPDATE TAMPILAN HERO ---

                            // Ganti Warna Panel Kiri
                            heroPanel.style.backgroundColor = color;

                            // Ganti Judul & Harga
                            heroTitle.innerText = name.toUpperCase();
                            heroPrice.innerText = price;
                            heroVol.innerText = "🧴 " + volume;

                            // Update Deskripsi agar lebih personal
                            heroDesc.innerText = "Nikmati kesegaran asli dari " + name + ". Diproses dengan bahan pilihan untuk kualitas terbaik.";

                            // Ganti Gambar dengan Efek Fade In
                            heroImg.style.opacity = 0; // Hilang sejenak
                            setTimeout(() => {
                                heroImg.src = img;
                                heroImg.style.opacity = 1; // Muncul lagi
                                heroImg.classList.add('fade-in'); // Trigger animasi CSS
                            }, 200);

                            // Ganti Link WhatsApp agar pesan otomatis terisi nama produk
                            const waNumber = "628123456789"; // Ganti nomor Anda disini
                            const waMessage = `Halo saya tertarik ingin membeli ${name} seharga ${price}`;
                            heroBtnWa.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMessage)}`;

                            // --- SCROLL KE ATAS ---
                            // Scroll halus ke bagian paling atas halaman
                            window.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
                        });
                    });
                });
            </script>

    </body>

    </html>
@endsection