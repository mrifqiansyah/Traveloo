<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketTravel;
use App\Models\Pemesanan;

class HomeController extends Controller
{
    public function beranda()
    {
        $paketUtama = PaketTravel::limit(3)->get();
        $paketTopGlobal = PaketTravel::orderByDesc('paket_id')->limit(4)->get();
        $notifikasi = Pemesanan::orderByDesc('tanggal_pesan')->limit(5)->get();

        return view('pages.user.home', compact('paketUtama', 'paketTopGlobal', 'notifikasi'));
    }
}
