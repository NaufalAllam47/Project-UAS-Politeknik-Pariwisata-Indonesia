<?php

namespace Database\Seeders;

use App\Models\MitraIndustri;
use Illuminate\Database\Seeder;

class MitraIndustriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_perusahaan' => 'Accor Hotels', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://group.accor.com'],
            ['nama_perusahaan' => 'Marriott International', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.marriott.com'],
            ['nama_perusahaan' => 'Garuda Indonesia', 'sektor' => 'Maskapai Penerbangan', 'logo_path' => null, 'website_url' => 'https://www.garuda-indonesia.com'],
            ['nama_perusahaan' => 'Panorama JTB Tours', 'sektor' => 'Agen Perjalanan', 'logo_path' => null, 'website_url' => 'https://www.panoramajtb.com'],
            ['nama_perusahaan' => 'The Ritz-Carlton', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.ritzcarlton.com'],
            ['nama_perusahaan' => 'Singapore Airlines', 'sektor' => 'Maskapai Penerbangan', 'logo_path' => null, 'website_url' => 'https://www.singaporeair.com'],
            ['nama_perusahaan' => 'Bali Hospitality Group', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.balihospitality.com'],
            ['nama_perusahaan' => 'Traveloka', 'sektor' => 'Teknologi Pariwisata', 'logo_path' => null, 'website_url' => 'https://www.traveloka.com'],
        ];

        foreach ($items as $item) {
            MitraIndustri::firstOrCreate(
                ['nama_perusahaan' => $item['nama_perusahaan']],
                $item
            );
        }
    }
}
