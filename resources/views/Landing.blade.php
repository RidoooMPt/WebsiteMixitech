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
    <a href="https://api.whatsapp.com/send?phone=6282231683554&text=Halo,%20ada%20yang%20ingin%20saya%20tanyakan%20terkait%20produk%20di%20distributorstavolt.com" class="contact-admin">Hubungi Admin</a>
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

<div class="right-section">
  <!-- Why Us -->
  <div class="why-us">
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
        <h3>The Lates Technology</h3>
        <p>Menggunakan teknologi terkini untuk solusi IT Anda.</p>
      </div>
    </div>

    <div class="card">
      <img src="{{ asset('images/why_us-3.png') }}">
      <div>
        <h3>Free Consultan</h3>
        <p>Memberikan solusi IT terbaik tanpa biaya konsultasi.</p>
      </div>
    </div>

    <div class="card">
      <img src="{{ asset('images/why_us-4.png') }}">
      <div>
        <h3>Official Warranty</h3>
        <p>Untuk kemudahan garansi produk dan service maka dapat diclaimkan di kantor kami</p>
      </div>
    </div>

        <div class="card">
      <img src="{{ asset('images/why_us-4.png') }}">
      <div>
        <h3>Service Pickup</h3>
        <p>Gratis ongkos kirim untuk area Surabaya dan sekitar nya.Kami melayani pengambilan di tempat anda</p>
      </div>
    </div>

        <div class="card">
      <img src="{{ asset('images/why_us-4.png') }}">
      <div>
        <h3>Fast Response</h3>
        <p>Kami akan melayani anda dengan cepat dan tepat sampai solusi IT anda terpenuhi.</p>
      </div>
    </div>

        <div class="card">
      <img src="{{ asset('images/why_us-4.png') }}">
      <div>
        <h3>Lifetime Support</h3>
        <p>Kami memberikan garansi dukungan seumur hidup untuk anda yang sudah menjadi customer setia kami.</p>
      </div>
    </div>
  </div>

  <!-- Kerja Sama -->
  <div class="kerjasama">
    <h2 class="title-box">Kerja Sama dengan Kami</h2>

    <h3>Komputer & Aksesoris</h3>
    <div class="logos">
        <img src="{{ asset('images/ijo tech icon.png') }}">
        <img src="{{ asset('images/zyrex icon.png') }}">
        <img src="{{ asset('images/lenovo icon.png') }}">
        <img src="{{ asset('images/microsoft.png') }}">
        <img src="{{ asset('images/intel icon.png') }}">
        <img src="{{ asset('images/logitech.png') }}">
        <img src="{{ asset('images/Dell icon.png') }}">
        <img src="{{ asset('images/lg.png') }}">
        <img src="{{ asset('images/intel icon.png') }}">
      </div>

      <h3>Printer & Scanner</h3>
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

      <h3>uniteruptible power</h3>
      <div class="logos">
        <img src="{{ asset('images/kenika.png') }}">
        <img src="{{ asset('images/ica.png') }}">
        <img src="{{ asset('images/prolink.png') }}">
        <img src="{{ asset('images/apc.png') }}">
      </div>

      <h3>fogging machine</h3>
      <div class="logos">
        <img src="{{ asset('images/longray.png') }}">
        <img src="{{ asset('images/tac.png') }}">
        <img src="{{ asset('images/swingfog.png') }}">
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
                  <p>Menyediakan berbagai macam pengadaan hardware/software baik melalui jalur tender/penunjukan langsung untuk produk IT & Elektronik. Saat ini kami untuk beberapa produk berstatus Distributor & Authorized Dealer sehingga siap melayani Pengadaan di Instansi Pendidikan, Perkantoran, Perusahaan, Pemerintah, BUMN/D dll. Melalui chanel SIPLAH, PADIUMKM, LKPP(E-Katalog) & LPSE.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Pemeliharaan <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Divisi ini menyediakan jasa berupa perbaikan dan perawatan hardware ataupun sistem yang mengalami gangguan atau tidak stabil, maintenance bisa dilakukan secara berkala (terus-menerus/kontrak) atau sekali datang. Seperti perawatan pada UPS, Stavolt, Komputer, Mesin Fotokopi/Printer, Mesin Fogging dll.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Jaringan & Keamanan <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Divisi ini melayani jasa instalasi baru/optimalisasi instalasi lama/perbaikan terkait Networking (Data), Voice dan Security System seperti Instalasi Jaringan, Access Point, Cloud System, Management Bandwidth, Hotspot, Data Center, Integrasi Software, IP-PABX, Access Door, CCTV dll.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Software <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Divisi ini menyediakan jasa berupa pembuatan aplikasi Android, IOS, Web-Base, IoT, Desktop Base, Sofrware Lab Bahasa, E-Learning dll.</p>
                </div>
              </div>
              <div class="accordion-item">
                <button class="accordion-header">Divisi Elektronik & industri <span class="arrow">▼</span></button>
                <div class="accordion-content">
                  <p>Divisi ini menyediakan berbagai produk Elektronik & Industrial seperti Printer 3D, Printer CNC, Mesin KIOSK, Mesin Fotokopi, Stavolt, Electricity Treatment System (ETS), UPS, Mesin Fogging, Barrier Gate, Fire Alarm, Robotic Automation System dll</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Web Produk -->
          <div class="panel">
            <h3 class="title-box">Web Produk Kami</h3>
            <div class="link-list">
              <a href="#">Stavoltmatsuyama.com →</a>
              <a href="#">Distributoralatfogging.com →</a>
              <a href="#">Distributorupsapc.com →</a>
              <a href="#">Distributorstavolt.com →</a>
              <a href="#">stafolt.co.id →</a>
            </div>
          </div>
        </div>

       <!-- Kolom Kanan -->
<div class="right-panel">
  <h3 class="title-box">Produk Kami</h3>
  <div class="product-grid">
    <a href="/produk/matsuyama-500" class="product-card">
      <img src="{{ asset('images/Matsuyama1.jpg') }}">
      <p>Stavolt Matsuyama 500 VA</p>
    </a>
    <a href="/produk/matsuyama-1000" class="product-card">
      <img src="{{ asset('images/Matsuyama2.jpg') }}">
      <p>Stavolt Matsuyama 1000 VA</p>
    </a>
    <a href="/produk/ups-ica-1200" class="product-card">
      <img src="{{ asset('images/Matsuyama3.jpg') }}">
      <p>UStavolt Matsuyama 2000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000" class="product-card">
      <img src="{{ asset('images/Matsuyama4.jpg') }}">
      <p>Stavolt Matsuyama 5000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-matsunaga1" class="product-card">
      <img src="{{ asset('images/Matsunaga1.jpg') }}">
      <p>Stavolt Matsunaga 500 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-matsunaga2" class="product-card">
      <img src="{{ asset('images/Matsunaga2.jpg') }}">
      <p>Stavolt Matsunaga 1000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-matsunaga3" class="product-card">
      <img src="{{ asset('images/Matsunaga3.jpg') }}">
      <p>Stavolt Matsunaga 2000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-matsunaga4" class="product-card">
      <img src="{{ asset('images/Matsunaga4.jpg') }}">
      <p>Stavolt Matsunaga 5000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-1" class="product-card">
      <img src="{{ asset('images/UPS1.jpg') }}">
      <p>UPS ICA 500 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-2" class="product-card">
      <img src="{{ asset('images/UPS2.jpg') }}">
      <p>UPS ICA 1000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-3" class="product-card">
      <img src="{{ asset('images/UPS3.jpg') }}">
      <p>UPS ICA 2000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-4" class="product-card">
      <img src="{{ asset('images/UPS4.jpg') }}">
      <p>UPS ICA 3000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-5" class="product-card">
      <img src="{{ asset('images/UPS5.jpg') }}">
      <p>UPS ICA 5000 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-5" class="product-card">
      <img src="{{ asset('images/Fogging1.jpg') }}">
      <p>Kyoto fogging 500 VA</p>
    </a>
    <a href="/produk/ups-ica-3000-5" class="product-card">
      <img src="{{ asset('images/Fogging2.jpg') }}">
      <p>kenika fogging 1000 VA</p>
    </a>
  </div>
</div>


        </div>
      </section>

      <!-- SLIDE 4 : Artikel + Head Office -->
<!-- =============== SLIDE 4 =============== -->
<section class="slide slide-4" id="slide4">
  <div class="content-wrapper">

    <!-- Artikel -->
    <div class="artikel-section">
      <h3>Artikel Kami</h3>

      <!-- Tombol scroll -->
      <button class="scroll-btn left">&#10094;</button>
      <button class="scroll-btn right">&#10095;</button>

      <div class="artikel-container" id="artikelContainer">
        <div class="artikel-card">
          <img src="{{ asset('images/Matsuyama4.jpg') }}" alt="">
          <h4>Mengenal lebih Dekat Stavolt Matsuyama</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="{{ asset('images/Matsuyama1.jpg') }}" alt="">
          <h4>Tips Memilih Stavolt</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="{{ asset('images/Matsuyama2.jpg') }}" alt="">
          <h4>Perawatan Stavolt Agar Awet</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
        <div class="artikel-card">
          <img src="{{ asset('images/Matsunaga2.jpg') }}" alt="">
          <h4>Kelebihan Stavolt Dibanding Stabilizer Lain</h4>
          <a href="#" class="btn-link">Buka Artikel →</a>
        </div>
      </div>
        </div>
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
</section>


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
