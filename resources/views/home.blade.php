<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tasty Food</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">TASTY FOOD</div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Tentang</a></li>
        <li><a href="#">Berita</a></li>
        <li><a href="#">Galeri</a></li>
        <li><a href="#">Kontak</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h2>HEALTHY</h2>
      <h3>TASTY FOOD</h3>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
      <a href="#" class="btn">Tentang Kami</a>
    </div>
    <div class="hero-image">
      <img src="{{ asset('ASET/img-4-2000x2000.png') }}" alt="Healthy Food" />
    </div>
  </section>

  <!-- Tentang Kami -->
  <section class="tentang">
    <h3>TENTANG KAMI</h3>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
  </section>

  <!-- Kategori Makanan -->
  <section class="kategori">
    <div class="card"><img src="{{ asset('ASET/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" alt=""><h4>LOREM IPSUM</h4></div>
    <div class="card"><img src="{{ asset('ASET/img-2.png') }}" alt=""><h4>LOREM IPSUM</h4></div>
    <div class="card"><img src="{{ asset('ASET/img-3.png') }}" alt=""><h4>LOREM IPSUM</h4></div>
    <div class="card"><img src="{{ asset('ASET/img-4.png') }}" alt=""><h4>LOREM IPSUM</h4></div>
  </section>

  <!-- Berita -->
  <section class="berita">
    <div class="container-berita">
      <div class="berita-kiri">
        <img src="{{ asset('ASET/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Berita Utama">
        <div class="berita-konten">
          <h3>LOREM IPSUM DOLOR SIT AMET</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
          <a href="#" class="btn-link">Baca Selengkapnya</a>
        </div>
      </div>
      <div class="berita-kanan">
        <div class="berita-item">
          <img src="{{ asset('ASET/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" alt="Thumbnail Berita">
          <p>Berita singkat pertama tentang topik yang sedang tren.</p>
        </div>
        <div class="berita-item">
          <img src="{{ asset('ASET/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" alt="Thumbnail Berita">
          <p>Update informasi terbaru seputar makanan sehat.</p>
        </div>
        <div class="berita-item">
          <img src="{{ asset('ASET/jimmy-dean-Jvw3pxgeiZw-unsplash.jpg') }}" alt="Thumbnail Berita">
          <p>Tips memasak cepat dan sehat untuk keluarga.</p>
        </div>
        <div class="berita-item">
          <img src="{{ asset('ASET/luisa-brimble-HvXEbkcXjSk-unsplash.jpg') }}" alt="Thumbnail Berita">
          <p>Menu baru akan diluncurkan minggu depan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Galeri -->
  <section class="galeri">
    <h3>GALERI KAMI</h3>
    <div class="galeri-grid">
      <img src="{{ asset('ASET/brooke-lark-nBtmglfY0HU-unsplash.jpg') }}">
      <img src="{{ asset('ASET/ella-olsson-mmnKI8kMxpc-unsplash.jpg') }}">
      <img src="{{ asset('ASET/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}">
      <img src="{{ asset('ASET/jonathan-borba-Gkc_xM3VY34-unsplash.jpg') }}">
      <img src="{{ asset('ASET/mariana-medvedeva-iNwCO9ycBlc-unsplash.jpg') }}">
      <img src="{{ asset('ASET/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}">
    </div>
    <a href="#" class="btn">LIHAT LEBIH BANYAK</a>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-about">
        <h4>TASTY FOOD</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
      </div>
      <div class="footer-links">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Galeri</a></li>
          <li><a href="#">Testimonial</a></li>
          <li><a href="#">Promo</a></li>
        </ul>
      </div>
      <div class="footer-privacy">
        <h4>Privacy</h4>
        <ul>
          <li><a href="#">Karir</a></li>
          <li><a href="#">Tentang Kami</a></li>
          <li><a href="#">Kontak Kami</a></li>
          <li><a href="#">Servis</a></li>
        </ul>
      </div>
      <div class="footer-contact">
        <h4>Contact Info</h4>
        <p>Email: tastyfood@gmail.com</p>
        <p>Telepon: +62 812 3456 7890</p>
        <p>Lokasi: Kota Bandung, Jawa Barat</p>
      </div>
    </div>
    <div class="footer-social">
      <a href="#">🔵</a>
      <a href="#">🔷</a>
    </div>
  </footer>

</body>
</html>
