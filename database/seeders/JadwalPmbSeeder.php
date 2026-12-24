<?php

namespace Database\Seeders;

use App\Models\JadwalPmb;
use Illuminate\Database\Seeder;

class JadwalPmbSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'gelombang' => 'Gelombang 1',
                'jalur_masuk' => 'Jalur Prestasi',
                'tanggal_buka' => '2026-11-01',
                'tanggal_tutup' => '2027-01-15',
                'biaya_daftar' => 200000,
                'brosur_url' => '/brosur/brosur-pmb-2027.pdf',
                'is_active' => true,
            ],
            [
                'gelombang' => 'Gelombang 2',
                'jalur_masuk' => 'Jalur Reguler / Tes',
                'tanggal_buka' => '2027-01-20',
                'tanggal_tutup' => '2027-03-15',
                'biaya_daftar' => 250000,
                'brosur_url' => '/brosur/brosur-pmb-2027.pdf',
                'is_active' => true,
            ],
            [
                'gelombang' => 'Gelombang 3',
                'jalur_masuk' => 'Jalur Mandiri',
                'tanggal_buka' => '2027-04-01',
                'tanggal_tutup' => '2027-06-30',
                'biaya_daftar' => 300000,
                'brosur_url' => '/brosur/panduan-pendaftaran.pdf',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            JadwalPmb::firstOrCreate(
                [
                    'gelombang' => $item['gelombang'],
                    'jalur_masuk' => $item['jalur_masuk'],
                ],
                $item
            );
        }
    }
}
