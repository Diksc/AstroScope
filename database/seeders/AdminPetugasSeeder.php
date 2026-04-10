<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\user;
use Illuminate\Support\Facades\Hash;

class AdminPetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
             'username' => 'admin',
            'password' => Hash::make('admin123'),
            'nama' => 'Administrator',
            'role' => 'admin',
            'kelas' => null
        ]);
        User::create([
             'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'nama' => 'Petugas',
            'role' => 'Petugas',
            'kelas' => null
        ]);
        User::create([
             'username' => 'user',
            'password' => Hash::make('user123'),
            'nama' => 'user',
            'role' => 'user',
            'kelas' => null
        ]);
    }
}
