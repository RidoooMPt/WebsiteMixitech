<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MIXITECH - Mixing Technology For Tomorrow</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <!-- ================== HAMBURGER ================== -->
  <button class="hamburger-btn" id="hamburgerBtn">
    <div class="hamburger-line"></div>
    <div class="hamburger-line"></div>
    <div class="hamburger-line"></div>
  </button>

  <!-- ================== SIDEBAR ================== -->
  <div class="sidebar" id="sidebar">
    <div class="logo">
      <div class="logo-img">
        <img src="{{ asset('images/Mixitech.png') }}">
      </div>
    </div>
    <a href="#slide1" class="nav-item active">Beranda</a>
    <a href="#slide2" class="nav-item">Visi Misi</a>
    <a href="#slide3" class="nav-item">Divisi</a>
    <a href="#slide4" class="nav-item">Jasa Kami</a>
    <a href="#" class="contact-admin">Hubungi Admin</a>
  </div>

  <!-- ================== SLIDES WRAPPER ================== -->
  <div class="slides-wrapper">
    <div class="slides" id="slides">
      
      <!-- =============== SLIDE 1 =============== -->
      <section class="slide about-section" id="slide1">
        <div class="image-placeholder">
          <img src="{{ asset('images/Komputer.jpg') }}" alt="About">
        </div>
        <div class="about-content">
          <button class="about-btn">Siapa Kami?</button>
          <p>
            Berdiri pada tahun 2011, PT. Anriz Global Connection memiliki brand patent produk IJOTECH & AGCSMART. 
            Pada tahun 2019 berdiri PT Mixitech Graha Teknik berpengalaman dalam menangani pengadaan Barang/Jasa 
            melalui LKPP, LPSE, SIPLAH, SIKAP, EPROC dan Swasta baik secara langsung maupun tender dengan standar ISO & SMK3.
          </p>
        </div>
      </section>

      <!-- =============== SLIDE 2 =============== -->
      <section class="slide slide-2" id="slide2">
        <div class="container">
          <!-- Kolom Kiri (Visi Misi) -->
        <div class="visi-misi">
          <h2 class="title-box">Visi & Misi</h2>

          <div class="visi-box">
            <h3>Visi</h3>
            <p>Mitra Terbaik Untuk Solusi Masalah IT & Elektronik.</p>
          </div>

          <div class="visi-box">
            <h3>Misi</h3>
            <p>Memberikan berbagai produk/jasa berkualitas dengan layanan terbaik sesuai standar ISO & SMK3.</p>
            <p>Menyediakan tenaga kerja profesional sesuai bidangnya.</p>
            <p>Gerak cepat dalam memberikan solusi.</p>
          </div>

          <div class="visi-box">
            <h3>Value</h3>
            <p>Berbudi Baik, Disiplin, Safety First, On Target, High Spirit, Totalitas, 3S (Senyum, Sapa, Salam).</p>
            <p>Bermotto: Jujur, Amanah, Profesional.</p>
          </div>
        </div>

        <!-- Kolom Kanan (Why Us & Kerjasama) -->
        <div class="scroll-section">
          <h2 class="title-box">Mengapa Harus Kami?</h2>

          <div class="card">
            <img src="{{ asset('images/why_us-1.png') }}">
            <div>
              <h3>Experience</h3>
              <p>Lebih dari 10 tahun menangani project IT di seluruh Indonesia.</p>
            </div>
          </div>

          <div class="card">
            <img src="{{ asset('images/why_us-2.png') }}">
            <div>
              <h3>Teknologi Terbaru</h3>
              <p>Menggunakan teknologi terkini untuk solusi IT Anda.</p>
            </div>
          </div>

          <div class="card">
            <img src="{{ asset('images/why_us-3.png') }}">
            <div>
              <h3>Konsultasi Gratis</h3>
              <p>Memberikan solusi IT terbaik tanpa biaya konsultasi.</p>
            </div>
          </div>

          <div class="card">
            <img src="{{ asset('images/why_us-4.png') }}">
            <div>
              <h3>Garansi Resmi</h3>
              <p>Dukungan garansi resmi untuk produk & service.</p>
            </div>
          </div>

          <h2 class="title-box">Kerja Sama dengan Kami</h2>

          <h3>Komputer & Aksesoris</h3>
    <div class="logos">
      <img src="{{ asset('images/inforce.png') }}">
      <img src="{{ asset('images/epson.png') }}">
      <img src="{{ asset('images/canon.png') }}">
      <img src="{{ asset('images/maxel.png') }}">
    </div>

    <h3>Stavolt & Stabilizer</h3>
    <div class="logos">
      <img src="{{ asset('images/matsuyama.png') }}">
      <img src="{{ asset('images/matsunaga.png') }}">
      <img src="{{ asset('images/yoritsu icon.png') }}">
      <img src="{{ asset('images/panasonic.png') }}">
    </div>

    <h3>Perangkat jaringan</h3>
    <div class="logos">
      <img src="{{ asset('images/hikvision.png') }}">
      <img src="{{ asset('images/tplink.png') }}">
      <img src="{{ asset('images/mikrotik.png') }}">
    </div>

    <h3>ETS</h3>
    <div class="logos">
      <img src="{{ asset('images/ets.png') }}">
    </div>

    <h3>Uninterruptible Power</h3>
    <div class="logos">
      <img src="{{ asset('images/kenika.png') }}">
      <img src="{{ asset('images/ica.png') }}">
      <img src="{{ asset('images/prolink.png') }}">
      <img src="{{ asset('images/apc.png') }}">
    </div>

    <h3>Fogging Machine</h3>
    <div class="logos">
      <img src="{{ asset('images/longray.png') }}">
      <img src="{{ asset('images/tac.png') }}">
      <img src="{{ asset('images/swingfog.png') }}">
    </div>
  </div>
</div>
      </section>

      <!-- =============== SLIDE 3 =============== -->
      <section class="slide slide-3" id="slide3">
        <div class="content-wrapper">
          <!-- Kolom Kiri -->
        <div class="left-panel">
          <!-- Divisi -->
          <div class="panel">
            <h3 class="title-box">Divisi Kami</h3>
            <div class="accordion">
              <div class="accordion-item">
                <button class="accordion-header">Divisi Pengadaan <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Menyediakan solusi pengadaan barang IT & Elektronik.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Pemeliharaan <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Melayani perawatan & service perangkat IT.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Jaringan & Keamanan <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Solusi jaringan & keamanan data perusahaan.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Software <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Pembuatan software, aplikasi, dan sistem informasi.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Web Produk -->
          <div class="panel">
            <h3 class="title-box">Web Produk Kami</h3>
            <div class="link-list">
              <a href="#">Stavolt matsuyama corp →</a>
              <a href="#">Distributor alat fogging →</a>
              <a href="#">Distributor UPS & APC →</a>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="right-panel">
          <h3 class="title-box">Produk Kami</h3>
          <div class="product-grid">
            <div class="product-card"><img src="img/stavolt1.jpg"><p>Stavolt Matsuyama 500 VA</p></div>
            <div class="product-card"><img src="img/stavolt2.jpg"><p>Stavolt Matsuyama 1000 VA</p></div>
            <div class="product-card"><img src="img/ups1.jpg"><p>UPS ICA 1200 VA</p></div>
            <div class="product-card"><img src="img/ups2.jpg"><p>UPS ICA 3000 VA</p></div>
          </div>
        </div>
        </div>
      </section>

      <!-- =============== SLIDE 4 =============== -->
<!-- Artikel -->
<div class="artikel-section">
  <h3>Artikel Kami</h3>

  <!-- tombol scroll -->
  <button class="scroll-btn left" onclick="scrollArtikel(-1)">&#10094;</button>
  <button class="scroll-btn right" onclick="scrollArtikel(1)">&#10095;</button>

  <div class="artikel-grid" id="artikelGrid">
    <div class="artikel-card">
      <img src="img/stavolt1.jpg" alt="">
      <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
      <a href="#" class="btn-link">Buka Artikel →</a>
    </div>
    <div class="artikel-card">
      <img src="img/stavolt2.jpg" alt="">
      <h4>Tips Memilih Stavolt</h4>
      <a href="#" class="btn-link">Buka Artikel →</a>
    </div>
    <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="img/stavolt2.jpg" alt="">
          <h4>Tips Memilih Stavolt</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
                <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
                <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="img/stavolt1.jpg" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
  </div>
</div>

<!-- Head Office -->
<div class="head-office">
  <div class="map-box">
    <iframe src="https://www.google.com/maps/embed?pb=..." allowfullscreen></iframe>
  </div>
  <div class="office-info">
    <h3>Head Office</h3>
    <p>Jl. Jemur Andayani 50 Ruko Surya Inti Permata Blok D 86-87 Surabaya</p>
    <p><strong>Email :</strong> sales@mixitech.co.id</p>
    <p><strong>Phone :</strong> 082231683554 | 085813309135 | 08511788125</p>
    <div class="social-icons">
      <a href="#"><img src="{{ asset('images/youtube.png') }}"></a>
      <a href="#"><img src="{{ asset('images/ig.png') }}"></a>
      <a href="#"><img src="{{ asset('images/tiktok.png') }}"></a>
    </div>
  </div>
</div>


    </div>
  </div>

  <!-- ================== SLIDE NAVIGATION ================== -->
  <div class="navigation">
    <button id="prev">&#10094;</button>
    <button id="next">&#10095;</button>
  </div>

  <!-- ================== SLIDE INDICATORS ================== -->
  <div class="indicators" id="indicators">
    <div class="dot active" data-index="0"></div>
    <div class="dot" data-index="1"></div>
    <div class="dot" data-index="2"></div>
    <div class="dot" data-index="3"></div>
  </div>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
