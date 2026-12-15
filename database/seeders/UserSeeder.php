<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Buat akun admin utama untuk akses dashboard.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'aulya'],
            [
                'name' => 'Aulya Arsyifatiha Rahman',
                'email' => 'aulya@kebunaulya.test',
                'password' => 'aulya187',
            ]
        );
    }
}
