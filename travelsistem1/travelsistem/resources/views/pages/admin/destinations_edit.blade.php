@extends('layouts.app')

@section('title', 'Edit Destinasi')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Edit Data Destinasi</h4>
        </div>

        <div class="card-body p-4">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Error Message --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.destinations.update', $destination->paket_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-7">

                        {{-- Nama Paket --}}
                        <div class="mb-3">
                            <label for="nama_paket" class="form-label fw-bold">Nama Paket</label>
                            <input type="text" name="nama_paket" id="nama_paket" class="form-control form-control-lg"
                                value="{{ old('nama_paket', $destination->nama_paket) }}" required>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control"
                                rows="4" required>{{ old('deskripsi', $destination->deskripsi) }}</textarea>
                        </div>

                        {{-- Durasi & Harga --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="durasi" class="form-label fw-bold">Durasi (hari)</label>
                                <input type="number" name="durasi" id="durasi" class="form-control"
                                    value="{{ old('durasi', $destination->durasi) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label fw-bold">Harga</label>
                                <input type="number" name="harga" id="harga" class="form-control"
                                    value="{{ old('harga', $destination->harga) }}" required>
                            </div>
                        </div>

                        {{-- Image URL --}}
                        <div class="mb-3">
                            <label for="image_url" class="form-label fw-bold">URL Gambar</label>
                            <input type="text" name="image_url" id="image_url" class="form-control"
                                value="{{ old('image_url', $destination->image_url) }}" 
                                placeholder="https://example.com/image.jpg">
                        </div>

                    </div>

                    {{-- Col Gambar Preview --}}
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Preview Gambar Saat Ini:</label>

                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">
                                @if($destination->image_url)
                                    <img src="{{ $destination->image_url }}" 
                                         alt="Preview" 
                                         class="img-fluid rounded mb-2"
                                         style="max-height: 260px; object-fit: cover;">
                                @else
                                    <p class="text-muted fst-italic">Tidak ada gambar</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.destinations') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection