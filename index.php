<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lumea Hair Atelier - Kecantikan & Perawatan Profesional</title>
  <meta name="description" content="Salon kecantikan profesional dengan layanan hair, nail, spa, dan treatment wajah. Booking online sekarang!" />
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    :root {
      --primary: #d4a373;
      --secondary: #faf7f5;
      --dark: #2b2b2b;
      --light: #f8f5f3;
      --accent: #e8c7a2;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--light);
      color: var(--dark);
      line-height: 1.7;
    }

    h1, h2, h3, h4 {
      font-family: 'Playfair Display', serif;
      color: var(--dark);
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Header & Navbar */
    header {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: fixed;
      width: 100%;
      z-index: 1000;
      transition: 0.3s;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--primary);
      text-decoration: none;
    }

    .logo span {
      color: var(--dark);
    }

    .nav-links {
      display: flex;
      gap: 2rem;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .mobile-toggle {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Hero Section */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('img/tempat.jpg') center/cover no-repeat;
      display: flex;
      align-items: center;
      color: white;
      text-align: center;
    }

    .hero-content {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 1rem;
      color: white;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }

    .btn {
      display: inline-block;
      padding: 12px 30px;
      background: var(--primary);
      color: white;
      text-decoration: none;
      border-radius: 50px;
      font-weight: 600;
      transition: 0.3s;
      border: 2px solid var(--primary);
    }

    .btn:hover {
      background: transparent;
      color: var(--primary);
    }

    .btn-outline {
      background: transparent;
      color: white;
      border: 2px solid white;
      margin-left: 1rem;
    }

    .btn-outline:hover {
      background: white;
      color: var(--dark);
    }

    /* Services */
    .services {
      padding: 100px 0;
      background: white;
    }

    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }

    .section-title h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .section-title p {
      color: #666;
      max-width: 700px;
      margin: 0 auto;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
    }

    .service-card {
      background: var(--secondary);
      padding: 2rem;
      border-radius: 15px;
      text-align: center;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .service-card i {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .service-card h3 {
      margin-bottom: 1rem;
      font-size: 1.5rem;
    }

    /* About */
    .about {
      padding: 100px 0;
      background: var(--light);
    }

    .about-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .about-text h2 {
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
    }

    .about-img {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .about-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Gallery */
    .gallery {
      padding: 100px 0;
      background: white;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
    }

    .gallery-item {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: 0.3s;
    }

    .gallery-item:hover {
      transform: scale(1.05);
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Booking */
    .booking {
      padding: 100px 0;
      background: linear-gradient(135deg, var(--primary), #c98a5a);
      color: white;
      text-align: center;
    }

    .booking h2 {
      color: white;
      margin-bottom: 1rem;
    }

    .booking form {
      max-width: 600px;
      margin: 2rem auto 0;
      display: grid;
      gap: 1rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    .form-grid .full-width {
      grid-column: 1 / -1;
    }

    .booking form input,
    .booking form select,
    .booking form textarea {
      padding: 15px;
      border: none;
      border-radius: 8px;
      font-family: inherit;
      font-size: 1rem;
      transition: 0.3s;
    }

    .booking form input:focus,
    .booking form select:focus,
    .booking form textarea:focus {
      outline: 2px solid white;
      transform: scale(1.02);
    }

    .submit-btn {
      grid-column: 1 / -1;
      padding: 16px;
      background: white;
      color: var(--primary);
      border: none;
      border-radius: 50px;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-top: 1rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .submit-btn:hover {
      background: var(--light);
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn .btn-loading {
      color: var(--primary);
    }

    /* Success Message (Popup) */
    .success-popup {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
      opacity: 0;
      visibility: hidden;
      transition: 0.3s;
    }

    .success-popup.show {
      opacity: 1;
      visibility: visible;
    }

    .success-box {
      background: white;
      padding: 2rem 3rem;
      border-radius: 20px;
      text-align: center;
      max-width: 400px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
      transform: scale(0.8);
      transition: 0.4s ease;
    }

    .success-popup.show .success-box {
      transform: scale(1);
    }

    .success-box i {
      font-size: 3rem;
      color: #28a745;
      margin-bottom: 1rem;
    }

    .success-box h3 {
      color: var(--dark);
      margin-bottom: 0.5rem;
    }

    .success-box p {
      color: #555;
      margin-bottom: 1.5rem;
    }

    .close-popup {
      background: var(--primary);
      color: white;
      border: none;
      padding: 10px 25px;
      border-radius: 50px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .close-popup:hover {
      background: #b5895e;
    }

    /* Footer */
    footer {
      background: var(--dark);
      color: white;
      padding: 3rem 0 1rem;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .footer-col h3 {
      margin-bottom: 1rem;
      color: var(--primary);
    }

    .footer-col ul {
      list-style: none;
    }

    .footer-col ul li {
      margin-bottom: 0.5rem;
    }

    .footer-col a {
      color: #ccc;
      text-decoration: none;
      transition: 0.3s;
    }

    .footer-col a:hover {
      color: var(--primary);
    }

    .social-links {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
    }

    .social-links a {
      width: 40px;
      height: 40px;
      background: var(--primary);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: 0.3s;
    }

    .social-links a:hover {
      background: white;
      color: var(--primary);
    }

    .copyright {
      text-align: center;
      padding-top: 2rem;
      border-top: 1px solid #444;
      color: #aaa;
      font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .mobile-toggle {
        display: block;
      }

      .nav-links {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 100%;
        background: white;
        flex-direction: column;
        padding: 2rem;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      }

      .nav-links.active {
        left: 0;
      }

      .hero h1 {
        font-size: 2.5rem;
      }

      .about-content {
        grid-template-columns: 1fr;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      .btn-outline {
        margin-left: 0;
        margin-top: 1rem;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="container">
      <nav>
        <a href="#" class="logo">Lumea Hair<span>Atelier</span></a>
        <div class="mobile-toggle">
          <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#services">Layanan</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#gallery">Galeri</a></li>
          <li><a href="#booking">Booking</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section id="home" class="hero">
    <div class="hero-content">
      <h1>Selamat Datang di Lumea Hair Atelier</h1>
      <p>Perawatan kecantikan profesional dengan sentuhan kemewahan. Wujudkan penampilan impianmu bersama kami.</p>
      <div>
        <a href="#booking" class="btn">Booking Sekarang</a>
        <a href="#services" class="btn btn-outline">Lihat Layanan</a>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="services">
    <div class="container">
      <div class="section-title">
        <h2>Layanan Kami</h2>
        <p>Pilih perawatan terbaik untuk kecantikan dan kesehatan rambut, kulit, serta kuku Anda.</p>
      </div>
      <div class="services-grid">
        <div class="service-card">
          <i class="fas fa-cut"></i>
          <h3>Hair Treatment</h3>
          <p>Potong, cat, smoothing, keratin, hair spa, dan perawatan rambut lainnya.</p>
        </div>
        <div class="service-card">
          <i class="fas fa-spa"></i>
          <h3>Facial & Spa</h3>
          <p>Treatment wajah, massage relaksasi, body scrub, dan lulur tradisional.</p>
        </div>
        <div class="service-card">
          <i class="fas fa-hand-sparkles"></i>
          <h3>Manicure & Pedicure</h3>
          <p>Nail art, gel polish, extension, dan perawatan kuku premium.</p>
        </div>
        <div class="service-card">
          <i class="fas fa-female"></i>
          <h3>Makeup Artist</h3>
          <p>Makeup wisuda, prewedding, pesta, dan acara spesial lainnya.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="about">
    <div class="container">
      <div class="about-content">
        <div class="about-text">
          <h2>Tentang Lumea Hair Atelier</h2>
          <p>Lumea Hair Atelier didirikan pada tahun 2020 dengan visi menjadi salon kecantikan terdepan di kota ini. Kami menggunakan produk premium dan teknologi terbaru untuk menjamin kepuasan pelanggan.</p>
          <p>Tim kami terdiri dari stylist berpengalaman dan bersertifikat internasional. Setiap kunjungan adalah pengalaman relaksasi dan transformasi.</p>
          <a href="#booking" class="btn">Buat Janji</a>
        </div>
        <div class="about-img">
          <img src="img/tempat.jpeg" alt="Interior Salon">
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="gallery">
    <div class="container">
      <div class="section-title">
        <h2>Galeri Kami</h2>
        <p>Lihat hasil karya dan suasana nyaman di Lumea Hair Atelier.</p>
      </div>
      <div class="gallery-grid">
        <div class="gallery-item">
          <img src="img\download.jpeg" alt="Hair Styling">
        </div>
        <div class="gallery-item">
          <img src="img/facial.jpeg" alt="Facial Treatment">
        </div>
        <div class="gallery-item">
          <img src="img/nailArt.jpeg" alt="Nail Art">
        </div>
        <div class="gallery-item">
          <img src="img/makeup.jpeg" alt="Makeup">
        </div>
      </div>
    </div>
  </section>

  <!-- Booking -->
  <section id="booking" class="booking">
    <div class="container">
      <h2>Booking Online</h2>
      <p>Isi formulir di bawah ini untuk membuat janji temu. Kami akan menghubungi Anda segera.</p>
      <form id="bookingForm">
        <div class="form-grid">
          <input type="text" id="nama" placeholder="Nama Lengkap" required />
          <input type="tel" id="telp" placeholder="Nomor Telepon (WhatsApp)" required />
          <input type="email" id="email" placeholder="Email" required />
          <select id="layanan" required>
            <option value="">Pilih Layanan</option>
            <option>Hair Treatment</option>
            <option>Facial & Spa</option>
            <option>Manicure & Pedicure</option>
            <option>Makeup Artist</option>
          </select>
          <input type="date" id="tanggal" class="full-width" required />
          <textarea id="catatan" placeholder="Catatan (opsional)" rows="4" class="full-width"></textarea>
        </div>
        <button type="submit" id="submitBtn" class="submit-btn">
          <span class="btn-text">Kirim Booking</span>
          <span class="btn-loading" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i> Mengirim...
          </span>
        </button>
      </form>
    </div>
  </section>

  <!-- Success Popup -->
  <div class="success-popup" id="successPopup">
    <div class="success-box">
      <i class="fas fa-check-circle"></i>
      <h3>Booking Berhasil!</h3>
      <p>Terima kasih, kami akan segera menghubungi Anda melalui WhatsApp.</p>
      <button class="close-popup" onclick="closePopup()">Tutup</button>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-col">
          <h3>Lumea Hair Atelier</h3>
          <p>Salon kecantikan premium dengan layanan lengkap dan suasana nyaman.</p>
          <div class="social-links">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="footer-col">
          <h3>Jam Operasional</h3>
          <ul>
            <li>Senin - Jumat: 09.00 - 20.00</li>
            <li>Sabtu: 09.00 - 21.00</li>
            <li>Minggu: 10.00 - 18.00</li>
          </ul>
        </div>
        <div class="footer-col">
          <h3>Kontak</h3>
          <ul>
            <li><i class="fas fa-phone"></i> 0812-3456-7890</li>
            <li><i class="fas fa-envelope"></i> info@lumeahair.id</li>
            <li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 123, Jakarta</li>
          </ul>
        </div>
      </div>
      <div class="copyright">
        &copy; 2025 LumeaHair. All rights reserved.
      </div>
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navLinks = document.querySelector('.nav-links');

    mobileToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
        }
      });
    });

    // Booking Form - Show Success Popup
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const submitBtn = document.getElementById('submitBtn');
      const btnText = submitBtn.querySelector('.btn-text');
      const btnLoading = submitBtn.querySelector('.btn-loading');

      // Show loading
      btnText.style.display = 'none';
      btnLoading.style.display = 'flex';
      submitBtn.disabled = true;

      // Simulasi pengiriman (1 detik)
      setTimeout(() => {
        // Reset form
        this.reset();

        // Kembalikan tombol
        btnText.style.display = 'block';
        btnLoading.style.display = 'none';
        submitBtn.disabled = false;

        // Tampilkan popup sukses
        document.getElementById('successPopup').classList.add('show');
      }, 1000);
    });

    // Tutup popup
    function closePopup() {
      document.getElementById('successPopup').classList.remove('show');
    }

    // Header scroll effect
    window.addEventListener('scroll', () => {
      const header = document.querySelector('header');
      if (window.scrollY > 100) {
        header.style.background = 'rgba(255, 255, 255, 0.98)';
        header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.15)';
      } else {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
      }
    });
  </script>
</body>
</html>