@extends('layouts.app')

@section('title', 'Data Destinasi')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Paket Destinasi Travel</h2>

        <!-- Tombol Tambah Destinasi -->
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
            + Tambah Destinasi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Paket</th>
                    <th>Deskripsi</th>
                    <th>Durasi (hari)</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $destination)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $destination->nama_paket }}</td>
                    <td>{{ $destination->deskripsi }}</td>
                    <td>{{ $destination->durasi }} hari</td>
                    <td>Rp {{ number_format($destination->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('admin.destinations.edit', $destination->paket_id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.destinations.destroy', $destination->paket_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus destinasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data destinasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
