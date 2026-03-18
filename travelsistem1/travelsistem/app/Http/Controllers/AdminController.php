<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\PaketTravel;

class AdminController extends Controller
{
    private function isAdmin()
    {
        return session('admin_logged_in') === true;
    }

    private function ensureAdmin()
    {
        if (!$this->isAdmin()) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai admin');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        return view('pages.admin.dashboard', [
            'page' => 'dashboard',
            'bookingCount' => Pemesanan::count(),
            'userCount' => User::count(),
            'destinationCount' => PaketTravel::count(),
        ]);
    }

    public function bookings()
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        $bookings = Pemesanan::with('paket')->get();
        return view('pages.admin.dashboard', [
            'page' => 'bookings',
            'bookings' => $bookings,
        ]);
    }

    public function users()
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        $users = User::all();
        return view('pages.admin.dashboard', [
            'page' => 'users',
            'users' => $users,
        ]);
    }

    public function destroyUser($id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    public function editUser($id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        $user = User::findOrFail($id);
        return view('pages.admin.users_edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
        ]);
        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->email = $request->email;
        $user->save();
        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui.');
    }

    public function destinations()
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;
        $destinations = PaketTravel::all();
        return view('pages.admin.dashboard', [
            'page' => 'destinations',
            'destinations' => $destinations,
        ]);
    }

    public function editDestination($id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;

        $destination = PaketTravel::findOrFail($id);

        return view('pages.admin.destinations_edit', compact('destination'));
    }

    public function updateDestination(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;

        $destination = PaketTravel::findOrFail($id);

        $destination->nama_paket = $request->nama_paket;
        $destination->deskripsi = $request->deskripsi;
        $destination->durasi = $request->durasi;
        $destination->harga = $request->harga;

        if ($request->filled('image_url')) {
            $destination->image_url = $request->image_url;
        }

        $destination->save();

        return redirect()->route('admin.destinations')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function deleteDestination($id)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;

        $destination = PaketTravel::findOrFail($id);
        $destination->delete();

        return redirect()->route('admin.destinations')->with('success', 'Destinasi berhasil dihapus.');
    }

    // =====================================================================
    //  FORM TAMBAH DESTINASI  ← DITAMBAHKAN
    // =====================================================================
    public function createDestination()
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;

        return view('pages.admin.destinations_create');
    }

    // =====================================================================
    //  SIMPAN DESTINASI BARU  ← DITAMBAHKAN
    // =====================================================================
    public function storeDestination(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) return $redirect;

        $request->validate([
            'nama_paket' => 'required',
            'deskripsi' => 'required',
            'durasi' => 'required|integer',
            'harga' => 'required|integer',
            'image_url' => 'nullable|string'
        ]);

        PaketTravel::create([
            'nama_paket' => $request->nama_paket,
            'deskripsi' => $request->deskripsi,
            'durasi' => $request->durasi,
            'harga' => $request->harga,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('admin.destinations')->with('success', 'Destinasi baru berhasil ditambahkan.');
    }
        // ==========================
        // FEEDBACK (ADMIN)
        // ==========================
        public function feedback()
        {
            if ($redirect = $this->ensureAdmin()) return $redirect;

            $feedbacks = \App\Models\Feedback::orderBy('tanggal_kirim', 'desc')->get();

            return view('pages.admin.feedbackadmin', [ // pastikan file view: resources/views/pages/admin/feedbackadmin.blade.php
                'page' => 'feedback',
                'feedbacks' => $feedbacks
            ]);
        }

        public function deleteFeedback($id)
        {
            if ($redirect = $this->ensureAdmin()) return $redirect;

            \App\Models\Feedback::destroy($id);

            return redirect()->route('admin.feedback')->with('success', 'Feedback berhasil dihapus.');
        }
}
