<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'pemesanan_id';
    public $timestamps = false;

    protected $fillable = [
        'paket_id',
        'nama_pemesan',
        'telp_user',
        'kapasitas',
        'tanggal_pesan',
    ];

    public function paket()
    {
        return $this->belongsTo(PaketTravel::class, 'paket_id');
    }
    
}
