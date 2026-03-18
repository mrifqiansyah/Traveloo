<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // Field yang boleh diisi massal
    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    // Menyembunyikan dari JSON/API
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cast otomatis ke tipe tertentu
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
