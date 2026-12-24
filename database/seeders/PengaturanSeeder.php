<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteSettings::defaults() as $kunci => $nilai) {
            Pengaturan::firstOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai]
            );
        }
    }
}
