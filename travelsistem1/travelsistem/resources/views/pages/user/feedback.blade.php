@extends('layouts.app')

@section('title', 'Form Feedback')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0"><i class="bi bi-chat-left-dots"></i> Kirim Feedback Anda</h4>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('feedback.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required />
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required />
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan atau Saran</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Kirim Feedback</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center text-muted small">
                Kami menghargai masukan Anda 🙏
            </div>
        </div>
    </div>
</div>
@endsection