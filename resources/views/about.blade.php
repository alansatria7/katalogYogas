@extends('layouts.main')

@section('content')

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yogas Delima - About Us</title>
    <link rel="icon" href="../img/favicon.ico">
    <link rel="stylesheet" href="/css/about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  </head>

  <body>



    <section id="hero">
      <div class="hero-left">
        <h2>rasa alami, kualitas premium</h2>
        <h2>sirup yogas</h2>
        <h4>Inovasi rasa terbaik dari bahan pilihan</h4>
        <h4>Sempurnakan setiap momen anda</h4>
        <a href="/products" class="btn-catalog">Lihat katalog produk</a>
      </div>
      <div class="hero-right">
        <img src="{{ asset('img/family.png') }}" alt="Family">
      </div>
    </section>

    <div class="gap"></div>

    <section id="about">
      <h2 class="section-title">about us</h2>
      <div class="about-flex">
        <div class="card tentang">
          <img src="{{ asset('img/tentang.jpeg') }}" alt="Tentang Kami">
          <div class="text-about">
            <h2>Tentang Kami</h2>
            <p>
              Merupakan salah satu UMKM sirup yang berada di Desa Karangbener,
              Kecamatan Bae, Kabupaten Kudus. UMKM kami memproduksi dua jenis
              sirup, yaitu sirup dengan bahan alami dan sirup dengan bahan essense.
            </p>
          </div>
        </div>
        <div class="card small">
          <div class="icon"><i class="fas fa-star"></i></div>
          <h3>Visi</h3>
          <p>Menjadi merek sirup pilihan utama yang merevolusi cara menikmati minuman manis dengan rasa alami.</p>
        </div>
        <div class="card small">
          <div class="icon"><i class="fas fa-bullseye"></i></div>
          <h3>Misi</h3>
          <p>Memastikan setiap botol sirup diolah dari bahan alami pilihan, tanpa pengawet, dan memberikan manfaat
            terbaik.</p>
        </div>
      </div>
    </section>

    <section id="keunggulan">
      <div class="title">
        <h2>Keunggulan<br>Sirup Yogas Delima</h2>
        <span class="line"></span>
      </div>

      <div class="keunggulan-grid">
        <div class="item">
          <img src="../img/icon1.jpg" alt="">
          <p>Produk unggulan di Kabupaten Kudus dengan cita rasa khas dan berkualitas</p>
        </div>

        <div class="item">
          <img src="../img/icon2.jpg" alt="">
          <p>Nikmat Dalam Sajian Hangat Maupun Dingin</p>
        </div>

        <div class="item">
          <img src="../img/icon3.jpg" alt="">
          <p>Bahan Alami dan Sari Buah Pilihan</p>
        </div>

        <div class="item">
          <img src="../img/icon4.jpg" alt="">
          <p>Gula Murni Tanpa Pengawet</p>
        </div>

        <div class="item">
          <img src="../img/family.png" alt="">
          <p>Memiliki Banyak Varian Rasa</p>
        </div>

        <div class="item">
          <img src="../img/icon6.jpg" alt="">
          <p>Legalitas dan Bersertifikasi Halal</p>
        </div>
      </div>
    </section>

    <footer id="footer">
      <p>&copy; <span id="year"></span> Sirup Yogas Delima. All rights reserved</p>
      <p>Made with <i class="fas fa-heart"></i></p>
    </footer>

    <script src="script.js"></script>
  </body>

  </html>

@endsection