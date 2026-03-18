<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manajemen Sistem Travel</title>
  <style>
    /* ========== GLOBAL STYLES ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: #fff;
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* ========== HEADER ========== */
    header {
      height: 90vh;
      background: url('{{ asset('assets/home.jpg') }}') no-repeat center center/cover;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding-top: 80px;
      overflow: hidden;
      animation: fadeInBackground 1.2s ease-out forwards;
    }

    .header-content {
      position: relative;
      z-index: 1;
      text-align: center;
      color: #fff;
      padding: 1rem;
      animation: fadeInUp 1s ease forwards;
      opacity: 0;
    }

    .header-content h1 {
      font-size: clamp(2rem, 6vw, 3.5rem);
      font-weight: bold;
      margin-bottom: 1rem;
    }

    .header-content p {
      font-size: 1.2rem;
      margin-bottom: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .book-now {
      background-color: #ff0;
      color: #000;
      border: none;
      padding: 12px 30px;
      border-radius: 30px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      text-decoration: none;
    }

    .book-now:hover {
      background-color: #e6e600;
    }
    /* Optional overlay for clarity */
    header::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 1;
    }

    .search-box {
      position: relative;
      display: flex;
      max-width: 450px;
      width: 100%;
      margin-top: 2rem;
      z-index: 1;
      animation: fadeInUp 1.2s ease forwards;
      opacity: 0;
    }

    .search-box input {
      flex: 1;
      padding: 12px 16px;
      border-radius: 30px 0 0 30px;
      border: none;
      font-size: 1rem;
      outline: none;
      transition: box-shadow 0.3s ease;
    }

    .search-box input:focus {
      box-shadow: 0 0 12px rgba(255, 214, 0, 0.8);
    }

    .search-box button {
      background-color: #ffd600;
      border: none;
      border-radius: 0 30px 30px 0;
      padding: 0 20px;
      font-size: 1.2rem;
      cursor: pointer;
      transition: background 0.3s, transform 0.3s;
      animation: pulseButton 2s infinite;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .search-box button i.bi {
      font-size: 1.3rem;
      color: #000;
      transition: transform 0.2s ease;
    }

    .search-box button:hover i.bi {
      transform: scale(1.2);
    }

    .search-box button:hover {
      background-color: #e6c700;
    }

    /* ========== SECTION & CARDS ========== */
    .section {
      padding: 4rem 2rem;
      text-align: center;
      max-width: 1200px;
      margin: auto;
    }

    .section h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 2rem;
    }

    .card-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      justify-content: center;
    }

    .card {
      background: white;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      width: 240px;
      text-decoration: none;
      color: inherit;
      transition: transform 0.3s;
      opacity: 0;
      animation: fadeInUp 0.6s ease forwards;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
    }

    .card p {
      padding: 1rem;
      font-weight: 600;
      color: #444;
    }

    /* ========== TESTIMONIAL ========== */
    .testimonial-section {
      padding: 50px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .testimonial-wrapper {
      display: flex;
      padding: 40px;
      max-width: 1000px;
      width: 100%;
      gap: 40px;
      position: relative;
      flex-wrap: wrap;
    }

    .testimonial-left,
    .testimonial-right {
      flex: 1 1 300px;
    }

    .testimonial-left .subtitle {
      font-size: 12px;
      color: #6c757d;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }

    .testimonial-left .title {
      font-size: 32px;
      font-weight: bold;
      color: #0d1b2a;
      line-height: 1.3;
    }

    .dots {
      margin-top: 30px;
      display: flex;
      gap: 10px;
    }

    .dot {
      height: 10px;
      width: 10px;
      background-color: #ddd;
      border-radius: 50%;
      display: inline-block;
    }

    .dot.active {
      background-color: #007BFF;
    }

    .testimonial-box {
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
      position: relative;
    }

    .testimonial-box .quote {
      font-size: 15px;
      color: #4a4a4a;
      margin-bottom: 20px;
      line-height: 1.7;
    }

    .user-name {
      font-weight: bold;
      color: #0d1b2a;
      margin-bottom: 4px;
    }

    .user-location {
      font-size: 14px;
      color: #999;
    }

    /* ========== FOOTER ========== */
    .main-footer {
      background-color: #f9f9f9;
      padding: 60px 20px 20px;
      font-family: 'Poppins', sans-serif;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
      gap: 40px;
    }

    .footer-column {
      flex: 1;
      min-width: 180px;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      color: #000;
    }

    .logo .highlight {
      background-color: #ffead1;
      border-radius: 50%;
      padding: 2px 6px;
    }

    .desc {
      margin-top: 10px;
      color: #666;
      font-size: 14px;
      line-height: 1.6;
      max-width: 250px;
    }

    .footer-column h3 {
      font-size: 16px;
      margin-bottom: 12px;
      font-weight: 600;
      color: #000;
    }

    .footer-column ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-column ul li {
      margin-bottom: 8px;
    }

    .footer-column ul li a {
      text-decoration: none;
      color: #4a4a4a;
      font-size: 14px;
    }

    .footer-column ul li a:hover {
      color: #000;
    }

    .app-links p {
      margin: 16px 0 10px;
      font-size: 14px;
      color: #444;
    }

    .social-icons img {
      width: 30px;
      margin-right: 10px;
      border-radius: 50%;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .app-buttons img {
      height: 40px;
      margin-right: 10px;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      color: #777;
    }

    /* ========== ANIMATIONS ========== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInBackground {
      from {
        opacity: 1;
        transform: scale(1.02);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes pulseButton {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
    }

    /* ========== FEEDBACK BUTTON ========== */
    .feedback-btn {
      position: fixed;
      bottom: 20px;
      left: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
      background-color: #0d6efd;
      color: #fff;
      padding: 12px 20px;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      font-size: 14px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
      transition: all 0.3s ease;
      z-index: 10000;
      white-space: nowrap;
    }

    .feedback-btn:hover {
      background-color: #0b5ed7;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  @include('components.navbar')

<header class="header" style="background: url('{{ asset('assets/home.jpg') }}') no-repeat center center/cover;">
  <div class="header-content">
    <h1 style="font-size: 3.2rem; font-weight: 800; color: #fff; line-height: 1.3;">
      "Temukan Penerbangan Terbaik <br> Menuju Destinasi Impianmu"
    </h1>

    <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 1.5rem; margin-top: 1.5rem;">
      <span style="display: flex; align-items: center; gap: 0.5rem; color: white; font-weight: 600;">
        <span style="background-color: #00e676; border-radius: 50%; width: 22px; height: 22px; display: flex; justify-content: center; align-items: center;">
          <i class="bi bi-check" style="color: white; font-size: 12px;"></i>
        </span>
        Intuitive User Interface
      </span>
      <span style="display: flex; align-items: center; gap: 0.5rem; color: white; font-weight: 600;">
        <span style="background-color: #00e676; border-radius: 50%; width: 22px; height: 22px; display: flex; justify-content: center; align-items: center;">
          <i class="bi bi-check" style="color: white; font-size: 12px;"></i>
        </span>
        Transparent Booking Process
      </span>
      <span style="display: flex; align-items: center; gap: 0.5rem; color: white; font-weight: 600;">
        <span style="background-color: #00e676; border-radius: 50%; width: 22px; height: 22px; display: flex; justify-content: center; align-items: center;">
          <i class="bi bi-check" style="color: white; font-size: 12px;"></i>
        </span>
        Exceptional Customer Support
      </span>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
    <a href="{{ route('search') }}" class="book-now" style="text-align:center; display:inline-block;">Book now</a>
    </div>
  </div>
</header>

  <section class="section">
    <h2>Paket Travel</h2>
    <div class="card-grid">
      @forelse($paketUtama as $paket)
        <a href="{{ url('form_pemesanan/' . $paket->paket_id) }}" class="card">
          <img src="{{ asset($paket->image_url ?? 'assets/default.jpg') }}" alt="{{ $paket->nama_paket }}">
          <p><strong>{{ strtoupper($paket->nama_paket) }}</strong></p>
          <p>Harga: Rp{{ number_format($paket->harga, 0, ',', '.') }}</p>
        </a>
      @empty
        <p>Tidak ada paket.</p>
      @endforelse
    </div>
  </section>

  <section class="section">
    <h2>Top Global</h2>
    <div class="card-grid">
      @forelse($paketTopGlobal as $paket)
        <a href="{{ url('form_pemesanan/' . $paket->paket_id) }}" class="card">
          <img src="{{ asset($paket->image_url ?? 'assets/default.jpg') }}" alt="{{ $paket->nama_paket }}">
          <p><strong>{{ $paket->nama_paket }}</strong></p>
          <p>Harga: Rp{{ number_format($paket->harga, 0, ',', '.') }}</p>
        </a>
      @empty
        <p>Tidak ada destinasi top global.</p>
      @endforelse
    </div>
  </section>

  <a href="{{ url('feedback') }}" class="feedback-btn">💬 Feedback</a>
 <section class="section" id="testimonial">
    <h2>Testimoni Pelanggan</h2>
<div class="testimonial-section">
  <div class="testimonial-wrapper">
    <div class="testimonial-left">
      <p class="subtitle">TESTIMONIALS</p>
      <h2 class="title">What People Say <br> About Us.</h2>
      <div class="dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
      </div>
    </div>

    <div class="testimonial-right">
      <div class="testimonial-box">
        <p class="quote">“Saya senang sekali bisa liburan tanpa ribet berkat layanan dari Traveloo. Jadwalnya tepat waktu dan semua fasilitasnya sesuai harapan.”</p>
        <p class="user-name">Sarah Amelia</p>
        <p class="user-location">Jakarta, Indonesia</p>
      </div>
    </div>
  </div>
</div>

  </section>

  <footer style="background-color: #f8f8f8; padding: 2rem 1rem;"><footer class="main-footer">
  <div class="footer-container">
    <div class="footer-column">
      <h2 class="logo">Travel<span class="highlight">lo</span></h2>
      <p class="desc">Book your trip in minute, get full control for much longer.</p>
    </div>

    <div class="footer-column">
      <h3>Company</h3>
      <ul>
        <li><a href="#">About</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Mobile</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>Contact</h3>
      <ul>
        <li><a href="#">Help/FAQ</a></li>
        <li><a href="#">Press</a></li>
        <li><a href="#">Affiliates</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>More</h3>
      <ul>
        <li><a href="#">Airlinefees</a></li>
        <li><a href="#">Airline</a></li>
        <li><a href="#">Low fare tips</a></li>
      </ul>
    </div>

    <div class="footer-column app-links">
      <div class="social-icons">
        <a href="#"><img src="{{ asset('assets/logo/fb.jpg') }}" alt="Facebook" /></a>
        <a href="#"><img src="{{ asset('assets/logo/ig.jpg') }}" alt="Instagram" /></a>
        <a href="#"><img src="{{ asset('assets/logo/wa.jpg') }}" alt="WhatsApp" /></a>
      </div>
      <p>Discover our app</p>
      <div class="app-buttons">
        <a href="#"><img src="{{ asset('assets/logo/googleplay.jpg') }}" alt="Google Play" /></a>
        <a href="#"><img src="{{ asset('assets/logo/appstore.jpg') }}" alt="App Store" /></a>
      </div>
    </div>
  </div>
    <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 30px;">
      <img src="{{ asset('assets/logo-maskapai/logo-maskapai1.jpeg') }}" alt="Maskapai 1" style="height: 40px;">
      <img src="{{ asset('assets/logo-maskapai/logo-maskapai2.jpeg') }}" alt="Maskapai 2" style="height: 40px;">
      <img src="{{ asset('assets/logo-maskapai/logo-maskapai3.jpeg') }}" alt="Maskapai 3" style="height: 40px;">
    </div>
    <p style="text-align: center; margin-top: 1rem;">&copy; 2025 Travello. All rights reserved.</p>
  </footer>
</body>
</html>