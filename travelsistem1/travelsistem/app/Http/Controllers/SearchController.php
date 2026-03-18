<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketTravel;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        $results = PaketTravel::where('nama_paket', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        return view('pages.user.search', compact('keyword', 'results'));
    }
}
