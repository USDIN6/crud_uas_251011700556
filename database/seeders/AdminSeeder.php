<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun administrator default Auralis Acoustics.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Auralis Admin',
                'email' => 'admin@auralisaudio.com',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
