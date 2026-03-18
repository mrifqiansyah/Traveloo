<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketTravel;

class PaketController extends Controller
{
    public function show($id)
    {
        $data = PaketTravel::findOrFail($id); // Ambil data berdasarkan paket_id
        return view('pages.user.viewtiket', compact('data')); // perbaikan path view
    }
}
