<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourPackageSeeder extends Seeder
{
    public function run(): void
    {
        $prodiIds = ProgramStudi::query()->pluck('id', 'slug');

        $items = [
            [
                'prodi' => 'manajemen-perhotelan',
                'nama_paket' => 'Table Manner & Teaching Hotel Tour',
                'slug' => 'table-manner-teaching-hotel-tour',
                'durasi' => '1 Hari',
                'harga' => 250000,
                'kapasitas_min' => 20,
                'kapasitas_max' => 40,
                'deskripsi' => "Pelatihan etika jamuan internasional dan tur fasilitas Teaching Hotel standar bintang lima. Peserta mempelajari tata cara makan formal, penggunaan peralatan fine dining, etiket komunikasi di meja makan, serta melihat langsung alur operasional hotel.\n\nKegiatan dipandu instruktur berpengalaman dan diakhiri dengan praktik makan siang lima sajian di mockup restaurant kampus.",
                'fasilitas_termasuk' => [
                    'Sertifikat peserta',
                    'Makan siang fine dining 5 sajian',
                    'Tur fasilitas Teaching Hotel',
                    'Materi table manner internasional',
                    'Pendampingan instruktur bersertifikat',
                ],
                'thumbnail_path' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=80',
                'is_active' => true,
            ],
            [
                'prodi' => 'seni-kuliner',
                'nama_paket' => 'Junior Chef Cooking & Pastry Class',
                'slug' => 'junior-chef-cooking-pastry-class',
                'durasi' => 'Half Day',
                'harga' => 185000,
                'kapasitas_min' => 15,
                'kapasitas_max' => 30,
                'deskripsi' => "Kelas memasak interaktif untuk pelajar dan umum bersama chef instruktur Seni Kuliner. Peserta diajak mengolah hidangan pembuka, utama, dan dessert sederhana dengan teknik dasar yang benar.\n\nSemua bahan, perlengkapan chef, dan apron disediakan. Hasil masakan dapat dinikmati bersama di akhir sesi.",
                'fasilitas_termasuk' => [
                    'Sertifikat peserta',
                    'Apron & chef hat',
                    'Bahan praktik premium',
                    'Makan siang hasil masakan',
                    'Tur Kitchen Lab & Pastry',
                ],
                'thumbnail_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80',
                'is_active' => true,
            ],
            [
                'prodi' => 'manajemen-perhotelan',
                'nama_paket' => 'Hospitality & Tourism Career Camp',
                'slug' => 'hospitality-tourism-career-camp',
                'durasi' => '2H1M',
                'harga' => 650000,
                'kapasitas_min' => 25,
                'kapasitas_max' => 50,
                'deskripsi' => "Program kemah karier pariwisata selama dua hari satu malam di Teaching Hotel. Peserta menginap, mengikuti simulasi departemen hotel, site visit ke hotel bintang lima, dan sesi career talk bersama praktisi industri.\n\nCocok untuk siswa SMK pariwisata, mahasiswa, dan komunitas yang ingin mengenal karier hospitality secara menyeluruh.",
                'fasilitas_termasuk' => [
                    'Menginap 1 malam di Teaching Hotel',
                    '6 kali makan & coffee break',
                    'Sertifikat & modul kegiatan',
                    'Site visit hotel bintang 5',
                    'Career talk bersama praktisi industri',
                ],
                'thumbnail_path' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1000&q=80',
                'is_active' => true,
            ],
            [
                'prodi' => 'usaha-perjalanan-wisata',
                'nama_paket' => 'Explore Bali Heritage & Travel Simulation',
                'slug' => 'explore-bali-heritage-travel-simulation',
                'durasi' => '1 Hari',
                'harga' => 210000,
                'kapasitas_min' => 15,
                'kapasitas_max' => 35,
                'deskripsi' => "Kunjungan edukatif ke destinasi warisan budaya Bali yang dipadukan dengan simulasi perencanaan paket wisata di Travel Agency Lab. Peserta belajar menyusun itinerary, menghitung biaya perjalanan, dan mempraktikkan pemanduan singkat.\n\nProgram ini menggabungkan apresiasi budaya dengan kompetensi teknis industri perjalanan wisata.",
                'fasilitas_termasuk' => [
                    'Sertifikat peserta',
                    'Simulasi Travel Agency Lab',
                    'Modul perencanaan itinerary',
                    'Makan siang Nusantara',
                    'Pemandu wisata berlisensi',
                ],
                'thumbnail_path' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1000&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            $programStudiId = $prodiIds[$item['prodi']] ?? null;
            unset($item['prodi']);

            TourPackage::firstOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['program_studi_id' => $programStudiId])
            );
        }
    }
}
