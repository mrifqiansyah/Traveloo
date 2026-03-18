<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
      .sidebar {
          display: flex;
          flex-direction: column;
          height: 100vh;
          background: #1e1e1e;
      }
      .sidebar h4 {
          font-weight: bold;
      }
      .sidebar .nav-link {
          padding: 12px 15px;
          border-radius: 6px;
          transition: 0.2s;
      }
      .sidebar .nav-link:hover {
          background: rgba(255,255,255,0.1);
      }
      .sidebar .nav-link.active {
          background: #ffc107;
          color: #000 !important;
          font-weight: bold;
      }
      .bottom-buttons {
          margin-top: auto;
      }
  </style>
</head>

<body>
<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <nav class="col-md-2 text-white p-3 sidebar">

      <h4 class="text-center mb-4">Admin Travel</h4>

      <!-- Menu Utama -->
      <ul class="nav flex-column">

        <li class="nav-item">
          <a class="nav-link text-white {{ $page == 'dashboard' ? 'active' : '' }}" 
             href="{{ route('admin.dashboard') }}">
             Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white {{ $page == 'bookings' ? 'active' : '' }}" 
             href="{{ route('admin.bookings') }}">
             Bookings
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white {{ $page == 'users' ? 'active' : '' }}" 
             href="{{ route('admin.users') }}">
             Users
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white {{ $page == 'destinations' ? 'active' : '' }}" 
             href="{{ route('admin.destinations') }}">
             Destinations
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white {{ $page == 'feedback' ? 'active' : '' }}" 
             href="{{ route('admin.feedback') }}">
             Feedback
          </a>
        </li>

      </ul>

      <!-- Tombol Bagian Bawah -->
      <div class="bottom-buttons mt-4">
        <a href="/" class="btn btn-outline-light w-100 mb-2">
          Keluar
        </a>
      </div>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="col-md-10 p-4">

      @if ($page == 'dashboard')

        <div class="row text-center mb-4">

          <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card bg-warning shadow-sm">
              <div class="card-body">
                <h5>Bookings</h5>
                <h4>{{ $bookingCount }}</h4>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card bg-warning shadow-sm">
              <div class="card-body">
                <h5>Users</h5>
                <h4>{{ $userCount }}</h4>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-lg-3 mb-3">
            <div class="card bg-warning shadow-sm">
              <div class="card-body">
                <h5>Destinations</h5>
                <h4>{{ $destinationCount }}</h4>
              </div>
            </div>
          </div>

        </div>

      @elseif ($page == 'users')
        @include('pages.admin.users')

      @elseif ($page == 'bookings')
        @include('pages.admin.bookings')

      @elseif ($page == 'destinations')
        @include('pages.admin.destinations')

      @elseif ($page == 'feedback')
        @include('pages.admin.feedback')

      @else
        <h4>Halaman tidak ditemukan</h4>

      @endif

    </main>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
