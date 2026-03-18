<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Sidebar */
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

        /* Bottom logout button */
        .bottom-buttons {
            margin-top: auto;
        }

        /* Card styling for content */
        .card {
            border-radius: 12px;
        }

        /* Table styling */
        table.table th,
        table.table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-2 text-white p-3 sidebar">

            <h4 class="text-center mb-4">Admin Panel</h4>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white {{ ($page ?? '') == 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ ($page ?? '') == 'bookings' ? 'active' : '' }}" href="{{ route('admin.bookings') }}">Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ ($page ?? '') == 'users' ? 'active' : '' }}" href="{{ route('admin.users') }}">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ ($page ?? '') == 'destinations' ? 'active' : '' }}" href="{{ route('admin.destinations') }}">Destinations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ ($page ?? '') == 'feedback' ? 'active' : '' }}" href="{{ route('admin.feedback') }}">Feedback</a>
                </li>
            </ul>

            <!-- Bottom logout button -->
            <div class="bottom-buttons mt-4">
                <a href="/" class="btn btn-outline-light w-100 mb-2">Keluar</a>
            </div>

        </nav>

        <!-- Main Content -->
        <main class="col-md-10 p-4">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>