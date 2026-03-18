<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tiket</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7fa;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .content-wrapper {
      max-width: 960px;
      margin: 100px auto 40px auto; /* Jarak dari navbar */
      padding: 20px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #002a5c;
      margin-bottom: 12px;
    }

    .location {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 1rem;
      color: #555;
      margin-bottom: 16px;
    }

    .img-box {
      width: 100%;
      height: 320px;
      background-position: center;
      background-size: cover;
      border-radius: 14px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .rating {
      margin-top: 16px;
      font-size: 1rem;
      color: #ffc107;
      font-weight: 600;
    }

    .info-box {
      margin-top: 32px;
    }

    .info-box h3 {
      font-size: 1.2rem;
      margin-bottom: 12px;
      font-weight: 600;
      color: #002a5c;
    }

    .info-box p {
      text-align: justify;
      line-height: 1.6;
    }

    .price-box {
      margin-top: 32px;
      padding: 20px;
      background: #eaf1fb;
      border-radius: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .price {
      font-size: 1.6rem;
      font-weight: bold;
      color: #0077cc;
    }

    .btn-book {
      background-color: #0059b3;
      color: white;
      padding: 10px 24px;
      border-radius: 25px;
      border: none;
      text-decoration: none;
      font-weight: 600;
    }

    .btn-book:hover {
      background-color: #004a99;
      color: white;
    }

    @media (max-width: 768px) {
      h1 {
        font-size: 1.8rem;
        text-align: center;
      }

      .price-box {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .btn-book {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  {{-- Include navbar --}}
  @include('components.navbar')

  {{-- Konten Tiket --}}
  <div class="content-wrapper">
    <h1>{{ $data->nama_paket }}</h1>

    <div class="location">
      <i class="bi bi-geo-alt-fill"></i>
      <span>Seoul</span>
    </div>

    <div class="img-box" style="background-image: url('{{ asset($data->image_url ?? 'assets/default.jpg') }}');"></div>

    <div class="rating mt-2">
      <i class="bi bi-star-fill"></i> 4.7
    </div>

    <div class="info-box">
      <h3><i class="bi bi-info-circle-fill"></i> Deskripsi Paket</h3>
      <p>{!! nl2br(e($data->deskripsi)) !!}</p>
    </div>

    <div class="price-box">
      <div>
        <div class="text-muted small">Harga Mulai</div>
        <div class="price">Rp{{ number_format($data->harga, 0, ',', '.') }}</div>
      </div>
      <a href="{{ route('pemesanan.form', ['id' => $data->paket_id]) }}"class="btn-book">Booking Sekarang</a>
    </div>
  </div>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
