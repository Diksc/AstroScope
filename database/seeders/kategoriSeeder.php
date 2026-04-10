<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $kategoris = [
            ['id' => 1, 'nama_kategori' => 'Teleskop Optik', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama_kategori' => 'Lensa & Eyepiece', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama_kategori' => 'Mounting & Tripod', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama_kategori' => 'Kamera & Astrofotografi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama_kategori' => 'Alat Navigasi & Pendukung', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('kategoris')->insert($kategoris);
    }
}
