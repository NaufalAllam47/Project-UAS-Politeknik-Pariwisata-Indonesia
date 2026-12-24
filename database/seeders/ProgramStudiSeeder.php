<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Manajemen Perhotelan',
                'slug' => 'manajemen-perhotelan',
                'jenjang' => 'D4',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Program studi vokasi jenjang Sarjana Terapan yang menyiapkan pemimpin operasional hotel melalui pembelajaran di Teaching Hotel dan kemitraan dengan jaringan hotel bintang lima nasional serta internasional.',
                'prospek_karier' => "Front Office Manager\nHousekeeping Manager\nFood & Beverage Manager\nRevenue Manager\nGuest Relations Officer\nHotel General Manager",
                'is_active' => true,
            ],
            [
                'nama' => 'Usaha Perjalanan Wisata',
                'slug' => 'usaha-perjalanan-wisata',
                'jenjang' => 'D4',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Membentuk perencana perjalanan, tour leader, dan pengembang destinasi yang kreatif dengan penguasaan teknologi reservasi serta pemasaran wisata digital.',
                'prospek_karier' => "Travel Consultant\nTour Planner\nTicketing & Reservation Officer\nTour Leader / Pemandu Wisata\nMICE Coordinator\nTravel Entrepreneur",
                'is_active' => true,
            ],
            [
                'nama' => 'Seni Kuliner',
                'slug' => 'seni-kuliner',
                'jenjang' => 'D3',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Mengasah keahlian kuliner Nusantara, Asia, dan Barat dengan penguasaan teknik pastry, standar higiene, food styling, serta jiwa kewirausahaan kuliner.',
                'prospek_karier' => "Commis Chef\nDemi Chef\nPastry Chef\nGarde Manger\nF&B Supervisor\nWirausaha Kuliner",
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            ProgramStudi::firstOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
