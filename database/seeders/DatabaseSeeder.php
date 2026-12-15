<?php

namespace Database\Seeders;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => 'admin123', // otomatis di-hash oleh cast
        ]);

        Pelatihan::create([
            'tema' => 'Dasar Laravel 12',
            'mentor' => 'Afif Efendi',
            'platform' => 'Zoom',
            'waktu' => '2026-12-20 09:00:00',
        ]);

        Pelatihan::create([
            'tema' => 'UI/UX untuk Pemula',
            'mentor' => 'Siti Rahma',
            'platform' => 'Google Meet',
            'waktu' => '2026-12-22 13:00:00',
        ]);
    }
}
