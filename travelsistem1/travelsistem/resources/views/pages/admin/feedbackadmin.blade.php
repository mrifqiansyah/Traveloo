@extends('pages.admin.layout')

@section('title', 'Feedback Pengguna')

@section('content')
<div class="container-fluid">
    <div class="row">

        <!-- MAIN CONTENT -->
        <main class="col-md-10 p-4">

            <h2 class="mb-4">Feedback Pengguna</h2>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th style="width:5%;">No</th>
                                    <th style="width:15%;">Nama</th>
                                    <th style="width:20%;">Email</th>
                                    <th style="width:45%;">Pesan</th>
                                    <th style="width:15%;">Tanggal Kirim</th>
                                    <th style="width:5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feedbacks as $index => $fb)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $fb->nama }}</td>
                                        <td>{{ $fb->email }}</td>
                                        <td class="text-truncate" style="max-width: 300px;">{{ $fb->pesan }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($fb->created_at)->format('d M Y, H:i') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('admin.feedback.delete', $fb->feedback_id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus feedback ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3">Belum ada feedback.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-muted text-end">
                    <small>Halaman feedback pengguna TravelBook</small>
                </div>
            </div>

        </main>

    </div>
</div>

<!-- Tidak perlu style tambahan karena layout admin sudah memuat sidebar & CSS yang sama -->
@endsection