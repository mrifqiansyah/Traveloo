<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Tiket Travel | Traveloo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f2f6fc;
            font-family: 'Poppins', sans-serif;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .card-header-custom {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 30px;
        }
        .form-label {
            font-weight: 500;
        }
        .btn-custom {
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn-custom:hover {
            background: #1e40af;
        }
        .info-box {
            background-color: #eff6ff;
            border: 1px solid #93c5fd;
            padding: 15px 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h3 class="mb-0">Form Pemesanan Tiket Travel</h3>
                    <p class="mb-0 text-light small">Isi data pemesanan Anda dengan lengkap</p>
                </div>

                <div class="card-body p-4">

                    {{-- Paket Info --}}
                    <div class="info-box mb-4">
                        <strong>Informasi Paket:</strong><br>
                        Tujuan: <strong>{{ $data->nama_paket }}</strong><br>
                        Durasi: {{ $data->durasi }} hari<br>
                        Harga: Rp{{ number_format($data->harga, 0, ',', '.') }}
                    </div>

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data Anda:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form method="POST" action="{{ route('pemesanan.store') }}">
                        @csrf
                        <input type="hidden" name="paket_id" value="{{ $data->paket_id }}">

                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control" id="nama_pemesan" required placeholder="Nama lengkap">
                        </div>

                        <div class="mb-3">
                            <label for="telp_user" class="form-label">Nomor Telepon</label>
                            <input type="text" name="telp_user" class="form-control" id="telp_user" required placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Jumlah Orang</label>
                            <input type="number" name="kapasitas" class="form-control" id="kapasitas" required min="1" placeholder="Minimal 1 orang">
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_pesan" class="form-label">Tanggal Pemesanan</label>
                            <input type="date" name="tanggal_pesan" class="form-control" id="tanggal_pesan" required value="{{ now()->toDateString() }}">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-custom">Pesan Sekarang</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
