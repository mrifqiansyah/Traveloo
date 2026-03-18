@extends('layouts.app')

@section('title', 'Tambah Destinasi')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i> Tambah Destinasi Baru</h4>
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

            <form action="{{ route('admin.destinations.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-7">

                        {{-- Nama Paket --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Paket</label>
                            <input type="text" name="nama_paket" class="form-control form-control-lg"
                                placeholder="Contoh: Paket Bali 3 Hari" required>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"
                                rows="4" required placeholder="Tulis deskripsi paket"></textarea>
                        </div>

                        {{-- Durasi & Harga --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Durasi (hari)</label>
                                <input type="number" name="durasi" class="form-control"
                                    placeholder="3" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga</label>
                                <input type="number" name="harga" class="form-control"
                                    placeholder="1200000" required>
                            </div>
                        </div>

                        {{-- URL Gambar --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">URL Gambar (opsional)</label>
                            <input type="text" name="image_url" class="form-control"
                                placeholder="https://example.com/gambar.jpg"
                                oninput="previewImage(this.value)">
                        </div>

                    </div>

                    {{-- Col Preview Gambar --}}
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Preview Gambar:</label>

                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">
                                <img id="previewImg" 
                                     src="https://via.placeholder.com/300x200?text=Preview+Gambar"
                                     class="img-fluid rounded"
                                     style="max-height: 260px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-save me-1"></i> Simpan Destinasi
                    </button>

                    <a href="{{ route('admin.destinations') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

{{-- SCRIPT PREVIEW GAMBAR --}}
<script>
    function previewImage(url) {
        document.getElementById('previewImg').src = url || "https://via.placeholder.com/300x200?text=Preview+Gambar";
    }
</script>

@endsection
