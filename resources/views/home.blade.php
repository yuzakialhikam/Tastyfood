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
        <li><a href="#">HOME</a></li>
        <li><a href="#">TENTANG</a></li>
        <li><a href="#">BERITA</a></li>
        <li><a href="#">GALERI</a></li>
        <li><a href="#">KONTAK</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h2>HEALTHY</h2>
      <h3><strong>TASTY FOOD</strong></h3>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.</p>
      <a href="#" class="btn">TENTANG KAMI</a>
    </div>
    <div class="hero-image">
      <img src="{{ asset('ASET/img-4-2000x2000.png') }}" alt="Healthy Food" />
    </div>
  </section>

  <section class="tentang-home">
  <h2>Tentang Kami</h2>
  <p>
    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante
  </p>
</section>



  <!-- Kategori Makanan -->
<section class="kategori">
  <div class="card">
    <img src="{{ asset('ASET/anh-nguyen-kcA-c3f_3FE-unsplash.jpg') }}" alt="">
    <h4>LOREM IPSUM</h4>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
  </div>
  <div class="card">
    <img src="{{ asset('ASET/img-2.png') }}" alt="">
    <h4>LOREM IPSUM</h4>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
  </div>
  <div class="card">
    <img src="{{ asset('ASET/img-3.png') }}" alt="">
    <h4>LOREM IPSUM</h4>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
  </div>
  <div class="card">
    <img src="{{ asset('ASET/img-4.png') }}" alt="">
    <h4>LOREM IPSUM</h4>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
  </div>
</section>


 <section class="berita" id="berita">
  <h2 class="berita-title">BERITA KAMI</h2>
  <div class="container-berita">

    <!-- Berita Utama -->
    <div class="berita-kiri">
      <img src="{{ asset('ASET/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Main News">
      <div class="berita-konten">
        <h4>LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna dignissim cursus tempus. Duis viverra mauris ut turpis elementum elementum. Aliquam rutrum posuere tellus et suscipit. Curabitur facilisis lectus vitae eros malesuada eleifend.</p>
        <a href="#" class="btn-link">Read more</a>
      </div>
    </div>

    <!-- Berita Kecil (Grid 2x2 Sebelah Kanan) -->
    <div class="berita-kanan">
      <div class="berita-grid">
        @foreach ([
          'sanket-shah-SVA7TyHxojY-unsplash.jpg',
          'sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg',
          'jimmy-dean-Jvw3pxgeiZw-unsplash.jpg',
          'luisa-brimble-HvXEbkcXjSk-unsplash.jpg'
        ] as $image)
        <div class="berita-item">
          <img src="{{ asset('ASET/' . $image) }}" alt="News">
          <div>
            <h5>LOREM IPSUM</h5>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            <a href="#" class="btn-link">Read more</a>
          </div>
        </div>
        @endforeach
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
        <h4>Tasty Food</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
      </div>
      <div class="footer-links">
        <h4>Useful links</h4>
        <ul>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Hewan</a></li>
          <li><a href="#">Galeri</a></li>
          <li><a href="#">Testimonial</a></li>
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
