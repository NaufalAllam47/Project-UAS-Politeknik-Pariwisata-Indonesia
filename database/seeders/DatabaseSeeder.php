<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data awal aplikasi. Seluruh seeder bersifat idempoten
     * sehingga aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PengaturanSeeder::class,
            ProgramStudiSeeder::class,
            FasilitasSeeder::class,
            TourPackageSeeder::class,
            GallerySeeder::class,
            BeritaSeeder::class,
            JadwalPmbSeeder::class,
            MitraIndustriSeeder::class,
        ]);
    }
}
