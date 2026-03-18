<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\PaketTravel;
use Carbon\Carbon;

class PemesananController extends Controller
{
    public function showForm(Request $request)
    {
        $paket = PaketTravel::where('paket_id', $request->id)->firstOrFail();
        return view('pages.user.pesanan', ['data' => $paket]); // diperbaiki
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:pakettravel,paket_id',
            'nama_pemesan' => 'required|string|max:100',
            'telp_user' => 'required|string|max:20',
            'kapasitas' => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date|after_or_equal:today',
        ]);

        Pemesanan::create([
            'paket_id' => $request->paket_id,
            'nama_pemesan' => $request->nama_pemesan,
            'telp_user' => $request->telp_user,
            'kapasitas' => $request->kapasitas,
            'tanggal_pesan' => $request->tanggal_pesan,
        ]);

        return redirect()->route('home')->with('success', 'Pemesanan berhasil dilakukan!');
    }
}