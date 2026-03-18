@extends('layouts.app')

@section('title', 'Data Booking')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Data Pemesanan Tiket</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Pemesan</th>
                    <th>No. Telepon</th>
                    <th>Paket Travel</th>
                    <th>Kapasitas</th>
                    <th>Tanggal Pesan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->nama_pemesan }}</td>
                    <td>{{ $booking->telp_user }}</td>
                    <td>{{ $booking->nama_paket }}</td>
                    <td>{{ $booking->kapasitas }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal_pesan)->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pemesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
