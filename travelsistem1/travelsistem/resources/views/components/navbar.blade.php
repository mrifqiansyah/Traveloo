<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<nav class="navbar">
  <div class="navbar-container">
    <div class="navbar-brand">
      <i class="bi bi-airplane-engines-fill"></i>
      <span>Traveloo</span>
    </div>

    <input type="checkbox" id="menu-toggle" />
    <label for="menu-toggle" class="hamburger">
      <i class="bi bi-list"></i>
    </label>

    <div class="nav-links">
      <a href="{{ url('/home') }}">Home</a>
      <a href="{{ url('/search') }}">Flights</a>
      <a href="{{ url('/bookings') }}">Bookings</a>
      <a href="{{ url('/destinations') }}">Destinations</a>
      <a href="{{ url('/support') }}">Support</a>

      <!-- Notifikasi di sebelah kanan "Support" -->
      <div class="nav-item notif-wrapper" tabindex="0">
        <i class="bi bi-bell-fill"></i>
        @if ($notifikasi->count() > 0)
          <span class="notif-badge">{{ $notifikasi->count() }}</span>
        @endif

        <div class="notif-dropdown">
          <div class="notif-header">Notifikasi Pemesanan</div>
          @if ($notifikasi->count() > 0)
            @foreach ($notifikasi as $notif)
              <div class="notif-item">
                <strong>{{ $notif->nama_pemesan }}</strong><br>
                <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($notif->tanggal_pesan)->format('d-m-Y') }}
              </div>
            @endforeach
          @else
            <div class="notif-item">Tidak ada notifikasi.</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</nav>

<style>
/* NAVBAR STYLES */
.navbar {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 9999;
  background: linear-gradient(to right, #002a5c, #0059b3);
  color: white;
  width: 100%;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.navbar-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 10px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 50px;
}
.navbar-brand {
  display: flex;
  align-items: center;
  font-size: 1.2rem;
  font-weight: 600;
  gap: 8px;
  color: white;
}

/* NAV LINKS */
.nav-links {
  display: flex;
  align-items: center;
}
.nav-links a,
.nav-links .notif-wrapper {
  color: white;
  text-decoration: none;
  font-weight: 500;
  margin-left: 20px;
  font-size: 0.95rem;
  position: relative;
  cursor: pointer;
}
.nav-links a::after,
.nav-links .notif-wrapper::after {
  content: '';
  display: block;
  height: 2px;
  background: #fff;
  width: 0%;
  transition: 0.3s;
  position: absolute;
  bottom: -4px;
  left: 0;
}
.nav-links a:hover::after,
.nav-links .notif-wrapper:hover::after {
  width: 100%;
}

/* NOTIFIKASI BADGE */
.notif-badge {
  position: absolute;
  top: -6px;
  right: -8px;
  background-color: #ff5252;
  color: white;
  border-radius: 50%;
  padding: 2px 6px;
  font-size: 0.7rem;
}

/* NOTIFIKASI DROPDOWN */
.notif-dropdown {
  display: none;
  position: absolute;
  top: 28px;
  right: 0;
  background: #0059b3;
  color: white;
  width: 260px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  border-radius: 6px;
  z-index: 1000;
  overflow: hidden;
}
.notif-wrapper:hover .notif-dropdown,
.notif-wrapper:focus-within .notif-dropdown {
  display: block;
}
.notif-header {
  padding: 12px 16px;
  font-weight: bold;
  background: rgba(255,255,255,0.1);
  border-bottom: 1px solid rgba(255,255,255,0.2);
}
.notif-item {
  padding: 10px 16px;
  font-size: 0.9rem;
  border-bottom: 1px solid rgba(255,255,255,0.2);
}
.notif-item:last-child {
  border-bottom: none;
}
.notif-item i {
  margin-right: 5px;
  color: #ddd;
}

/* RESPONSIVE */
#menu-toggle { display: none; }
.hamburger {
  display: none;
  font-size: 1.8rem;
  color: white;
  cursor: pointer;
}
@media (max-width: 768px) {
  .hamburger { display: block; }
  .nav-links {
    position: absolute;
    top: 50px; left: 0; right: 0;
    background: linear-gradient(to right, #002a5c, #0059b3);
    flex-direction: column;
    align-items: flex-start;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.3s ease;
    padding: 0 20px;
  }
  #menu-toggle:checked ~ .nav-links {
    max-height: 400px;
    padding: 20px;
  }
  .nav-links a,
  .nav-links .notif-wrapper {
    margin: 10px 0;
    margin-left: 0;
    width: 100%;
  }
}
</style>
