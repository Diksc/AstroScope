<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alats = [
            // --- Kategori 1: Teleskop Optik ---
            ['nama_alat' => 'Teleskop Refraktor Celestron 70mm', 'kode_alat' => 'TEL-REF-001', 'kategori_id' => 1, 'stok' => 5, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 15000],
            ['nama_alat' => 'Teleskop Reflektor Newtonian 130mm', 'kode_alat' => 'TEL-REF-002', 'kategori_id' => 1, 'stok' => 3, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 25000],
            ['nama_alat' => 'Teleskop Cassegrain Maksutov 90mm', 'kode_alat' => 'TEL-CAS-001', 'kategori_id' => 1, 'stok' => 2, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 30000],
            ['nama_alat' => 'Dobsonian Orion SkyQuest 8"', 'kode_alat' => 'TEL-DOB-001', 'kategori_id' => 1, 'stok' => 2, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 50000],
            ['nama_alat' => 'Teleskop Surya Coronado PST', 'kode_alat' => 'TEL-SUN-001', 'kategori_id' => 1, 'stok' => 1, 'kondisi' => 'rusak_ringan', 'tarif_denda_per_hari' => 60000],
            ['nama_alat' => 'Teleskop Bresser Messier AR-102', 'kode_alat' => 'TEL-BRE-001', 'kategori_id' => 1, 'stok' => 4, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 20000],

            // --- Kategori 2: Lensa & Eyepiece ---
            ['nama_alat' => 'Eyepiece Plössl 10mm', 'kode_alat' => 'LEN-EYE-010', 'kategori_id' => 2, 'stok' => 10, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'Eyepiece Plössl 25mm', 'kode_alat' => 'LEN-EYE-025', 'kategori_id' => 2, 'stok' => 8, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'Barlow Lens 2x', 'kode_alat' => 'LEN-BAR-002', 'kategori_id' => 2, 'stok' => 5, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 8000],
            ['nama_alat' => 'Barlow Lens 3x', 'kode_alat' => 'LEN-BAR-003', 'kategori_id' => 2, 'stok' => 4, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 10000],
            ['nama_alat' => 'Filter Bulan (Moon Filter)', 'kode_alat' => 'LEN-FLT-MON', 'kategori_id' => 2, 'stok' => 15, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 2000],
            ['nama_alat' => 'Filter Matahari (Solar Filter)', 'kode_alat' => 'LEN-FLT-SUN', 'kategori_id' => 2, 'stok' => 6, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'Filter Polusi Cahaya (UHC)', 'kode_alat' => 'LEN-FLT-UHC', 'kategori_id' => 2, 'stok' => 3, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 10000],

            // --- Kategori 3: Mounting & Tripod ---
            ['nama_alat' => 'Tripod Aluminium Standar', 'kode_alat' => 'MNT-TRP-001', 'kategori_id' => 3, 'stok' => 6, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 10000],
            ['nama_alat' => 'Tripod Baja Heavy Duty', 'kode_alat' => 'MNT-TRP-002', 'kategori_id' => 3, 'stok' => 3, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 20000],
            ['nama_alat' => 'Mounting Equatorial (EQ2)', 'kode_alat' => 'MNT-EQT-002', 'kategori_id' => 3, 'stok' => 4, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 15000],
            ['nama_alat' => 'Mounting Altazimuth (AZ3)', 'kode_alat' => 'MNT-ALT-003', 'kategori_id' => 3, 'stok' => 5, 'kondisi' => 'rusak_ringan', 'tarif_denda_per_hari' => 12000],
            ['nama_alat' => 'Motor Drive Dual Axis EQ3', 'kode_alat' => 'MNT-MTR-003', 'kategori_id' => 3, 'stok' => 2, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 25000],
            ['nama_alat' => 'Mounting GoTo Motorized', 'kode_alat' => 'MNT-GTO-001', 'kategori_id' => 3, 'stok' => 1, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 50000],

            // --- Kategori 4: Kamera & Astrofotografi ---
            ['nama_alat' => 'Kamera CCD Astrofotografi ZWO', 'kode_alat' => 'CAM-ZWO-001', 'kategori_id' => 4, 'stok' => 2, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 40000],
            ['nama_alat' => 'T-Ring Adapter for Canon', 'kode_alat' => 'CAM-TRG-CAN', 'kategori_id' => 4, 'stok' => 5, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'T-Ring Adapter for Nikon', 'kode_alat' => 'CAM-TRG-NIK', 'kategori_id' => 4, 'stok' => 4, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'Smartphone Adapter Teleskop', 'kode_alat' => 'CAM-SMT-001', 'kategori_id' => 4, 'stok' => 10, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 3000],
            ['nama_alat' => 'Webcam Modifikasi Planetary', 'kode_alat' => 'CAM-WEB-001', 'kategori_id' => 4, 'stok' => 3, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 15000],

            // --- Kategori 5: Alat Navigasi & Pendukung ---
            ['nama_alat' => 'Binokular Astronomi 15x70', 'kode_alat' => 'ACC-BIN-015', 'kategori_id' => 5, 'stok' => 5, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 20000],
            ['nama_alat' => 'Binokular Standar 10x50', 'kode_alat' => 'ACC-BIN-010', 'kategori_id' => 5, 'stok' => 8, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 10000],
            ['nama_alat' => 'Laser Pointer Hijau Astronomi', 'kode_alat' => 'ACC-LSR-GRN', 'kategori_id' => 5, 'stok' => 6, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
            ['nama_alat' => 'Peta Bintang (Planisphere)', 'kode_alat' => 'ACC-MAP-001', 'kategori_id' => 5, 'stok' => 20, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 2000],
            ['nama_alat' => 'Senter Merah (Red Light Flashlight)', 'kode_alat' => 'ACC-FLS-RED', 'kategori_id' => 5, 'stok' => 12, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 3000],
            ['nama_alat' => 'Kompas Presisi Geologi', 'kode_alat' => 'ACC-CMP-001', 'kategori_id' => 5, 'stok' => 4, 'kondisi' => 'baik', 'tarif_denda_per_hari' => 5000],
        ];

        // Tambahkan timestamp saat ini ke semua data
        $now = now();
        foreach ($alats as &$alat) {
            $alat['created_at'] = $now;
            $alat['updated_at'] = $now;
        }

        // Insert ke database
        DB::table('alats')->insert($alats);
    }
}
