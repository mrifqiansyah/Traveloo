@extends('layouts.app')

@section('title', 'Cari')

@section('content')
    <style>
      h2 { color: #6F4C3E; }
      .card { 
        transition: transform 0.2s ease-in-out;
        cursor: pointer;
      }
        .card:hover { transform: translateY(-5px); }
        .card-img-top {
          height: 200px;
          object-fit: cover;
          border-top-left-radius: 20px;
          border-top-right-radius: 20px;
          padding: 10px;
      }

    </style>
</head>
<body>
  @include('components.navbar')
    <div class="container mt-5">
        <h2 class="text-center mb-4 pt-4">Hasil Pencarian: "{{ $keyword }}"</h2>
        
        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <form method="GET" action="{{ route('search') }}" class="d-flex">
                    <input type="text" name="keyword" class="form-control me-2" placeholder="Cari paket..." value="{{ old('keyword', $keyword) }}" />
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </form>
            </div>
        </div>
        
        <div class="row">
            @if($results->count())
            @foreach($results as $row)
            <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm" onclick="window.location.href='{{ url('about/' . $row->paket_id) }}'">
            <img src="{{ asset($row->image_url) }}" class="card-img-top" alt="{{ $row->nama_paket }}" />
            <div class="card-body">
                <h5 class="card-title">{{ $row->nama_paket }}</h5>
                <p class="card-text">{{ $row->deskripsi }}</p>
                <p class="card-text small">Durasi tiket: {{ $row->durasi }} hari</p>
                <p class="card-text fw-bold text-success">Rp {{ number_format($row->harga, 0, ',', '.') }}</p>
                <a class="btn btn-outline-primary mt-2" href="{{ url('about/' . $row->paket_id) }}" onclick="event.stopPropagation();">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="col-12">
        <p class="text-center fw-bold">Tidak ada hasil ditemukan.</p>
    </div>
    @endif
</div>

<div class="text-center mt-3">
    <a href="{{ url('/home') }}" class="btn btn-outline-secondary">← Kembali ke Beranda</a>
</div>
</div>
@endsection