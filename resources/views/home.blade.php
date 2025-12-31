@extends('layouts.main')

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirup Yogas - Jeruk Keprok</title>
    <link rel="stylesheet" href="/css/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
</head>

<body>



    <section class="hero-container" id="hero-bg">
        @include('layouts.navbar')


        <div class="hero-slider">
            <div class="hero-main active" data-bg="radial-gradient(circle, #ff8c00 0%, #e65c00 100%)">
                <h1 class="bg-text">JERUK KEPROK</h1>
                <div class="bottle-wrapper">
                    <img src="/img/trans11.png" class="bottle-img">
                </div>
                <img src="/img/JERUK_KEPROK.png" class="float-orange orange-1">
                <img src="/img/BGR2.png" class="float-orange orange-2">
                <img src="/img/BGR1.png" class="float-orange orange-3">

                <div class="hero-info">
                    <div class="text-group">
                        <h2>SIRUP YOGAS</h2>
                        <h4>JERUK KEPROK</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur.</p>
                        <button class="shop-now">SHOP NOW</button>
                    </div>
                    <div class="price-tag"><span>Rp 21.000</span></div>
                </div>
            </div>

            <div class="hero-main" data-bg="radial-gradient(circle, #f479a4ff 0%, #E83C91 100%)">
                <h1 class="bg-text">JAMBU BIJI</h1>
                <div class="bottle-wrapper">
                    <img src="/img/JAMBU-TRANS.png" class="bottle-img">
                </div>
                <img src="/img/JAMBU2.png" class="float-orange orange-4">
                <img src="/img/JAMBU1.png" class="float-orange orange-2">
                <img src="/img/JAMBU2.png" class="float-orange orange-3">

                <div class="hero-info">
                    <div class="text-group">
                        <h2>SIRUP YOGAS</h2>
                        <h4>Jambu biji</h4>
                        <p>Manisnya stroberi murni dalam setiap tetesnya.</p>
                        <button class="shop-now">SHOP NOW</button>
                    </div>
                    <div class="price-tag"><span>Rp 21.000</span></div>
                </div>
            </div>

            <div class="hero-main" data-bg="radial-gradient(circle, #794933ff 0%, #20140aff 100%)">
                <h1 class="bg-text">MOCCA</h1>
                <div class="bottle-wrapper">
                    <img src="/img/produk6.png" class="bottle-img">
                </div>
                <img src="/img/kopi2.png" class="float-orange orange-5">
                <img src="/img/cklt.png" class="float-orange orange-6">
                <img src="/img/kopi4.png" class="float-orange orange-3">

                <div class="hero-info">
                    <div class="text-group">
                        <h2>SIRUP YOGAS</h2>
                        <h4>LYCHEE SEGAR</h4>
                        <p>Aroma khas leci yang menyegarkan hari Anda.</p>
                        <button class="shop-now">SHOP NOW</button>
                    </div>
                    <div class="price-tag"><span>Rp 21.000</span></div>
                </div>
            </div>
        </div>

        <div class="slider-controls">
            <button class="prev" onclick="changeSlide(-1)">←</button>
            <button class="next" onclick="changeSlide(1)">→</button>
        </div>
    </section>

    <section class="product-section">
        <div class="product-container">
            <div class="section-header">
                <h2>PRODUCT KAMI</h2>
                <form action="{{ route('product') }}" method="GET" class="search-box">
                    <input type="text" name="search" id="searchInput" placeholder="Search"
                        value="{{ request('search') }}">
                    <button type="submit">
                        <i style="color: #ffffff;" class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <<div class="product-grid">
                @foreach($products->take(8) as $product)
                    @php
                        $gambarPilihan = rand(0, 1) == 0 ? $product->gambar_kaca : $product->gambar_plastik;
                    @endphp

                    <div class="product-card">
                        <div class="card-image {{ $product->bg }}">
                            <a href="">

                                <img src="{{ asset('img/' . $gambarPilihan) }}" alt="{{ $product->nama }}">

                            </a>
                        </div>

                        <div class="card-body">
                            <p class="vol">{{ $product->ml }}ml</p>
                            <h3 class="name">{{ $product->nama }}</h3>

                            <div class="card-footer">
                                <span class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                                <a href="{{ route('detail', $product->id) }}" class="btn-beli"
                                    style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Beli</a>
                            </div>
                        </div>
                    </div>
                @endforeach
        </div>





        </div>
    </section>

    <section class="about-section">
        <div class="about-container">
            <div class="about-content">
                <div class="about-text">
                    <h2>About Us</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur. In proin nec aliquam eget.
                        Cras facilisi urna volutpat ullamcorper odio in leo. Nibh nec tortor
                        sed etiam risus pretium diam luctus. Facilisis a tincidunt turpis
                        nunc et quam pretium orci lectus.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur. In proin nec aliquam eget.
                        Cras facilisi urna volutpat ullamcorper odio in leo. Nibh nec tortor
                        sed etiam risus pretium diam luctus.
                    </p>
                </div>
                <div class="about-image">
                    <img src="/img/bener2.png" alt="Koleksi Sirup Yogas">
                </div>
            </div>
        </div>
    </section>


    <section class="benefits-section">
        <div class="benefits-container">
            <div class="benefits-text">
                <span class="sub-title">Keunggulan</span>
                <h3>Bawa kamu ke vibe yang lebih baik, sambil nikmatin sirup murni dari buah asli.</h3>

                <div class="benefit-list">
                    <div class="benefit-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-apple-whole"></i>
                        </div>
                        <div class="item-desc">
                            <h4>Fresh dari buahnya</h4>
                            <p>Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <div class="item-desc">
                            <h4>100% Organic Product</h4>
                            <p>Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-mortar-pestle"></i>
                        </div>
                        <div class="item-desc">
                            <h4>100% Fresh Buah dan Herbal</h4>
                            <p>Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.Lorem ipsum dolor sit amet consectetur. Morbi semper accumsan sed vivamus sed felis
                                in.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="benefits-image">
                <img src="/img/bener3.png" alt="Fresh Drinks on Tray">
            </div>
        </div>
    </section>



    <script>
        function searchProduct() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let cards = document.getElementsByClassName('product-card');

            for (let i = 0; i < cards.length; i++) {
                let name = cards[i].querySelector('.name').innerText.toLowerCase();
                if (name.includes(input)) {
                    cards[i].style.display = "";
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    </script>




    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-main');
        const heroBg = document.getElementById('hero-bg');

        function changeSlide(direction) {
            // 1. Validasi Slide
            if (slides.length === 0) return;

            // 2. Sembunyikan slide aktif saat ini
            slides[currentSlide].classList.remove('active');

            // 3. Hitung index slide berikutnya
            currentSlide = (currentSlide + direction + slides.length) % slides.length;

            // 4. Tampilkan slide baru
            slides[currentSlide].classList.add('active');

            // 5. Update Background Gradient
            const newGradient = slides[currentSlide].getAttribute('data-bg');
            if (heroBg && newGradient) {
                heroBg.style.backgroundImage = newGradient;
            }

            // 6. Jalankan Semua Rangkaian Animasi
            runAllAnimations();
        }

        function runAllAnimations() {
            const activeSlide = slides[currentSlide];
            if (!activeSlide) return;

            // --- ANIMASI BG-TEXT (DARI KIRI) ---
            const bgText = activeSlide.querySelector('.bg-text');
            if (bgText) {
                bgText.classList.remove('animate-left');
                void bgText.offsetWidth;
                bgText.classList.add('animate-left');
            }

            // --- ANIMASI BOTTLE (DARI KANAN) ---
            const bottle = activeSlide.querySelector('.bottle-wrapper');
            if (bottle) {
                bottle.classList.remove('animate-right');
                void bottle.offsetWidth;
                bottle.classList.add('animate-right');
            }

            // --- ANIMASI BUAH (POP-IN) ---
            const fruits = activeSlide.querySelectorAll('.float-orange');
            fruits.forEach((img, index) => {
                img.classList.remove('animate-orange');
                void img.offsetWidth;
                setTimeout(() => {
                    img.classList.add('animate-orange');
                }, 300 + (index * 100)); // Muncul setelah botol masuk
            });

            // --- ANIMASI TEKS INFO (FLIP BAWAH KE ATAS) ---
            const infoElements = activeSlide.querySelectorAll('.text-group h2, .text-group h4, .text-group p, .shop-now');
            infoElements.forEach((el, index) => {
                el.classList.remove('animate-flip');
                void el.offsetWidth;
                setTimeout(() => {
                    el.classList.add('animate-flip');
                }, 500 + (index * 150)); // Muncul paling akhir secara berurutan
            });
        }

        // Inisialisasi Tombol Navigasi
        const navButtons = document.querySelectorAll('.slider-controls button');
        navButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                navButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Jalankan saat pertama kali halaman dibuka (Refresh)
        window.onload = runAllAnimations;
    </script>

</body>

</html>