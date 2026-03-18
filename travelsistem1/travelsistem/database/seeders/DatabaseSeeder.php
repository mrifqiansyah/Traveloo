<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

public function run(): void
{
    User::create([
        'username' => 'user1',
        'email' => 'user1@example.com',
        'password' => Hash::make('123456'), // pastikan terenkripsi
    ]);
}

}
