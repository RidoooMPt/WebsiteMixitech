<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MIXITECH - Mixing Technology For Tomorrow</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

 <a href="#slide1" class="nav-item active">
  <span>Beranda</span>
  <i class="fa-solid fa-chevron-right"></i>
</a>

  <a href="#slide2" class="nav-item">
    <span>Visi Misi</span>
    <i class="fa-solid fa-chevron-right"></i>
  </a>

  <a href="#slide3" class="nav-item">
    <span>Divisi</span>
    <i class="fa-solid fa-chevron-right"></i>
  </a>  

  <a href="https://api.whatsapp.com/send?phone=6282231683554&text=Halo,%20ada%20yang%20ingin%20saya%20tanyakan%20terkait%20produk%20di%20distributorstavolt.com" class="contact-admin">
    <i class="fa-solid fa-phone"></i>
    Hubungi Admin
  </a>
</div>

<!-- ================== SLIDE 1 ================== -->
<section class="slide slide-1" id="slide1">
  <div class="container">

    <!-- Banner -->
    <div class="banner">
      <img src="{{ asset('images/komputer.jpg') }}" alt="Banner Produk">
    </div>

    <!-- Artikel Kami -->
    <div class="artikel-section">
      <h2>Artikel Kami</h2>
      <div class="artikel-list" id="artikelContainer">
        <div class="artikel-card">
          <img src="{{ asset('images/Matsuyama1.jpg') }}" alt="Artikel 1">
          <h4>Mengenal lebih dekat Stavolt Matsuyama</h4>
          <a href="https://distributorstavolt.com/blog/stavolt-matsuyama-dan-matsunaga-ini-bedanya/" class="artikel-btn">Buka Artikel →</a>
        </div>

        <div class="artikel-card">
          <img src="{{ asset('images/Matsunaga2.jpg') }}" alt="Artikel 2">
          <h4>Tips Memilih Stavolt</h4>
          <a href="https://distributorstavolt.com/blog/cara-memilih-stavolt/" class="artikel-btn">Buka Artikel →</a>
        </div>

        <div class="artikel-card">
          <img src="{{ asset('images/UPS3.jpg') }}" alt="Artikel 3">
          <h4>Fungsi Utama Stavolt?</h4>
          <a href="https://distributorstavolt.com/blog/kenapa-kita-harus-memiliki-stavolt-ini-fungsi-manfaatnya/" class="artikel-btn">Buka Artikel →</a>
        </div>

        <div class="artikel-card">
          <img src="{{ asset('images/Matsuyama2.jpg') }}" alt="Artikel 4">
          <h4>Kenika UPS 3000 VA</h4>
          <a href="https://distributorstavolt.com/blog/stavolt-kenika/" class="artikel-btn">Buka Artikel →</a>
        </div>
      </div>
    </div>

    <!-- Tentang Kami -->
    <div class="about-section">
      <button class="about-btn">Siapa Kami?</button>
      <p>
        Berdiri pada tahun 2011, PT. Anriz Global Connection memiliki brand patent produk IJOTECH & AGCSMART.
        Pada tahun 2019 berdiri PT Mixitech Graha Teknik berpengalaman dalam menangani pengadaan Barang/Jasa
        melalui LKPP, LPSE, SIPLAH, SIKAP, EPROC dan Swasta baik secara langsung maupun tender dengan standar ISO & SMK3.
      </p>
    </div>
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

    <!-- Kolom Kanan (Why Us + Kerja Sama) -->
    <div class="right-section">
      <!-- Why Us -->
      <div class="why-us">
        <h2>Mengapa Harus Kami?</h2>

        <div class="card">
          <img src="{{ asset('images/why_us-1.png') }}" alt="experience">
          <div>
            <h3>Experience</h3>
            <p>Lebih dari 10 tahun menangani project IT di seluruh Indonesia.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-2.png') }}" alt="technology">
          <div>
            <h3>The Lates Technology</h3>
            <p>Menggunakan teknologi terkini untuk solusi IT Anda.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-3.png') }}" alt="consultant">
          <div>
            <h3>Free Consultan</h3>
            <p>Memberikan solusi IT terbaik tanpa biaya konsultasi.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-4.png') }}" alt="warranty">
          <div>
            <h3>Official Warranty</h3>
            <p>Untuk kemudahan garansi produk dan service maka dapat diclaimkan di kantor kami.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-5.png') }}" alt="pickup">
          <div>
            <h3>Service Pickup</h3>
            <p>Gratis ongkos kirim untuk area Surabaya dan sekitar nya. Kami melayani pengambilan di tempat anda.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-6.png') }}" alt="fast response">
          <div>
            <h3>Fast Response</h3>
            <p>Kami akan melayani anda dengan cepat dan tepat sampai solusi IT anda terpenuhi.</p>
          </div>
        </div>

        <div class="card">
          <img src="{{ asset('images/why_us-7.png') }}" alt="support">
          <div>
            <h3>Lifetime Support</h3>
            <p>Kami memberikan garansi dukungan seumur hidup untuk anda yang sudah menjadi customer setia kami.</p>
          </div>
        </div>
      </div>

      <!-- Kerja Sama -->
      <div class="kerjasama">
        <h2>Kerja Sama dengan Kami</h2>

        <h3>Komputer & Aksesoris</h3>
        <div class="logos">
          <img src="{{ asset('images/ijo tech icon.png') }}" alt="ijotech">
          <img src="{{ asset('images/zyrex icon.png') }}" alt="zyrex">
          <img src="{{ asset('images/lenovo icon.png') }}" alt="lenovo">
          <img src="{{ asset('images/microsoft.png') }}" alt="microsoft">
          <img src="{{ asset('images/intel icon.png') }}" alt="intel">
          <img src="{{ asset('images/logitech.png') }}" alt="logitech">
          <img src="{{ asset('images/Dell icon.png') }}" alt="dell">
          <img src="{{ asset('images/lg.png') }}" alt="lg">
        </div>

        <h3>Printer & Scanner</h3>
        <div class="logos">
          <img src="{{ asset('images/inforce.png') }}" alt="inforce">
          <img src="{{ asset('images/epson.png') }}" alt="epson">
          <img src="{{ asset('images/canon.png') }}" alt="canon">
          <img src="{{ asset('images/maxel.png') }}" alt="maxell">
        </div>

        <h3>Stavolt & Stabilizer</h3>
        <div class="logos">
          <img src="{{ asset('images/matsuyama.png') }}" alt="matsuyama">
          <img src="{{ asset('images/matsunaga.png') }}" alt="matsunaga">
          <img src="{{ asset('images/yoritsu icon.png') }}" alt="yoritsu">
          <img src="{{ asset('images/panasonic.png') }}" alt="panasonic">
        </div>

        <h3>Perangkat Jaringan</h3>
        <div class="logos">
          <img src="{{ asset('images/hikvision.png') }}" alt="hikvision">
          <img src="{{ asset('images/tplink.png') }}" alt="tplink">
          <img src="{{ asset('images/mikrotik.png') }}" alt="mikrotik">
        </div>

        <h3>ETS</h3>
        <div class="logos">
          <img src="{{ asset('images/ets.png') }}" alt="ets">
        </div>

        <h3>Uninteruptible Power</h3>
        <div class="logos">
          <img src="{{ asset('images/kenika.png') }}" alt="kenika">
          <img src="{{ asset('images/ica.png') }}" alt="ica">
          <img src="{{ asset('images/prolink.png') }}" alt="prolink">
          <img src="{{ asset('images/apc.png') }}" alt="apc">
        </div>

        <h3>Fogging Machine</h3>
        <div class="logos">
          <img src="{{ asset('images/longray.png') }}" alt="longray">
          <img src="{{ asset('images/tac.png') }}" alt="tac">
          <img src="{{ asset('images/swingfog.png') }}" alt="swingfog">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ================== SLIDE 3 ================== -->
<section class="slide-3" id="slide3">
  <div class="content-wrapper">
    
    <!-- ================== LEFT PANEL ================== -->
    <div class="left-panel">
      
      <!-- Divisi Kami -->
      <div class="panel">
        <h2 class="section-title">Divisi kami</h2>
        <div class="accordion">

          <div class="accordion-item active">
            <button class="accordion-header">
              DIVISI PENGADAAN <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
              Pengadaan perangkat IT dan kebutuhan elektronik industri.
            </div>
          </div>

          <div class="accordion-item">
            <button class="accordion-header">
              Divisi Pemeliharaan <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
              Perawatan, kalibrasi, dan servis perangkat IT serta alat ukur.
            </div>
          </div>

          <div class="accordion-item">
            <button class="accordion-header">
              Divisi Jaringan & Keamanan <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
              Pengadaan serta pengembangan jaringan komputer dan sistem keamanan.
            </div>
          </div>

          <div class="accordion-item">
            <button class="accordion-header">
              Divisi Pengembangan Perangkat Lunak <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
              Pembuatan aplikasi web, mobile, dan sistem informasi perusahaan.
            </div>
          </div>

          <div class="accordion-item">
            <button class="accordion-header">
              Divisi Elektronik & Industri <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
              Solusi sistem kontrol dan otomasi industri modern.
            </div>
          </div>

        </div>
      </div>

      <!-- Web Produk Kami -->
      <div class="panel">
        <h2 class="section-title">Web Produk kami</h2>
        <div class="link-list">
          <a href="https://stavoltmatsuyama.com/">Stavoltmatsuyama.com</a>
          <a href="https://distributoralatfogging.com/">Distributoralatfogging.com</a>
          <a href="https://distributorupsapc.com/">Distributorupsapc.com</a>
          <a href="https://distributorstavolt.com/">Distributorstavolt.com</a>
          <a href="https://mixitech.co.id/">Mixitech.co.id</a>
        </div>
      </div>
    </div>

    <!-- ================== RIGHT PANEL ================== -->
    <div class="right-panel">
      <h2 class="section-title">Produk kami</h2>
      <br>
      <h3>Stavolt</h3>
      <div class="product-grid">
        <a href="https://distributorstavolt.com/stavolt-matsunaga-jepang-2000f/" class="product-card">
          <img src="images/Matsunaga1.jpg" alt="Stavolt 1" />
          <p>Stavolt Matsuyama 3kVA</p>
        </a>
        <a href="https://distributorstavolt.com/stavolt-matsunaga-cina-3000-volt/" class="product-card">
          <img src="images/Matsunaga2.jpg" alt="Stavolt 2" />
          <p>Stavolt Matsuyama 5kVA</p>
        </a>
        <a href="https://distributorstavolt.com/stavolt-matsuyama-avr-5-gs/" class="product-card">
          <img src="images/Matsunaga3.jpg" alt="Stavolt 3" />
          <p>Stavolt Matsuyama 10kVA</p>
        </a>
        <a href="https://distributorstavolt.com/stavolt-matsuyama-avr-05gs/" class="product-card">
          <img src="images/Matsunaga4.jpg" alt="Stavolt 3" />
          <p>Stavolt Matsuyama 10kVA</p>
        </a>
      </div>

      <h3>Ups & Apc</h3>
      <div class="product-grid">
        <a href="https://distributorstavolt.com/ups-ica-3200va-ct1682b/" class="product-card">
          <img src="images/UPS1.jpg" alt="ICA 1" />
          <p>ICA KY700</p>
        </a>
        <a href="https://distributorstavolt.com/ups-apc-smart-ups-1500va-lcd-smt1500i/" class="product-card">
          <img src="images/UPS2.jpg" alt="ICA 1" />
          <p>ICA 1000VA</p>
        </a>
        <a href="https://distributorstavolt.com/ups-apc-smart-ups-200va-lcd-smc2000i/" class="product-card">
          <img src="images/UPS3.jpg" alt="ICA 1" />
          <p>ICA 1500VA</p>
        </a>
        <a href="https://distributorstavolt.com/ups-apc-1500va-lcd-br1500gi-lcd/" class="product-card">
          <img src="images/UPS5.jpg" alt="ICA 1" />
          <p>ICA SMC2000i</p>
        </a>
      </div>

      <h3>Alat fogging</h3>
      <div class="product-grid">
        <a href="https://distributoralatfogging.com/swingfog-sn50/" class="product-card">
          <img src="images/Fogging1.jpg" alt="ICA 1" />
          <p>Swingfog</p>
        </a>
        <a href="https://distributoralatfogging.com/kyodo-ulv-25/" class="product-card">
          <img src="images/Fogging2.jpg" alt="ICA 1" />
          <p>Kyodo</p>
        </a>
      </div>
  </div>
</section>
<!-- ================== FOOTER ================== -->
<footer class="footer">
  <div class="footer-container">
    
    <!-- MAP & INFO -->
    <div class="head-office">
      <div class="map-box">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.32531275134386!2d112.7408452299787!3d-7.330858345658545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb0a000b6471%3A0x3bdc3078e21a0cbe!2sPT.%20Mixitech%20Graha%20Teknik!5e0!3m2!1sid!2sid!4v1760328883788!5m2!1sid!2sid" 
          width="100%" 
          height="250" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy">
        </iframe>
      </div>

      <div class="office-info">
        <h3>Head Office</h3>
        <p>Jl. Jemur Andayani 50 Ruko Surya Inti Permata Blok D 86-87 Surabaya</p>
        <p><strong>Email :</strong> sales@mixitech.co.id</p>
        <p><strong>Phone :</strong> 082231683554 | 085813309135 | 08511788125</p>

        <div class="social-icons">
          <a href="https://www.youtube.com/@AGCSmart"><img src="{{ asset('images/youtube.png') }}" alt="YouTube"></a>
          <a href="https://www.instagram.com/mixitechsby/"><img src="{{ asset('images/ig.png') }}" alt="Instagram"></a>
          <a href="https://www.tiktok.com/@mixitech"><img src="{{ asset('images/tiktok.png') }}" alt="TikTok"></a>
        </div>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2025 PT Mixitech Indonesia. All rights reserved.</p>
  </div>
</footer>


  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
