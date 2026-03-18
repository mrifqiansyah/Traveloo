<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pemesanan;

class PaketTravel extends Model
{
    /**
     * Nama tabel yang digunakan
     */
    protected $table = 'pakettravel';

    /**
     * Primary key tabel
     */
    protected $primaryKey = 'paket_id';

    /**
     * Model ini tidak menggunakan timestamps (created_at & updated_at)
     */
    public $timestamps = false;

    /**
     * Kolom-kolom yang boleh diisi (mass assignable)
     */
    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'durasi',
        'harga',
        'image_url',
    ];

    /**
     * Relasi:
     * Satu paket travel bisa memiliki banyak pemesanan
     */
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'paket_id', 'paket_id');
    }
}
