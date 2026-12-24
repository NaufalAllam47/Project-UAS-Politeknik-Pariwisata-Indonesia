<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $packageIds = TourPackage::query()->pluck('id', 'slug');

        $items = [
            [
                'paket' => null,
                'judul' => 'Lobby Teaching Hotel',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Area lobby Teaching Hotel yang digunakan mahasiswa untuk simulasi resepsionis dan penyambutan tamu.',
                'is_featured' => true,
            ],
            [
                'paket' => null,
                'judul' => 'Praktik Front Office',
                'kategori' => 'praktik',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Mahasiswa Manajemen Perhotelan berlatih proses check-in tamu dengan standar layanan bintang lima.',
                'is_featured' => false,
            ],
            [
                'paket' => 'junior-chef-cooking-pastry-class',
                'judul' => 'Sesi Pastry Workshop',
                'kategori' => 'praktik',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Praktik pembuatan sourdough dan pastry bersama instruktur Kitchen Lab & Pastry.',
                'is_featured' => false,
            ],
            [
                'paket' => null,
                'judul' => 'Wisuda Angkatan XXIV',
                'kategori' => 'event',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Momen kelulusan 420 mahasiswa vokasi pariwisata yang siap berkarya di industri global.',
                'is_featured' => false,
            ],
            [
                'paket' => 'hospitality-tourism-career-camp',
                'judul' => 'Dokumenter Kunjungan SMK Pariwisata',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'video',
                'file_path' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                'caption' => 'Cuplikan kegiatan kunjungan edukatif siswa SMK Pariwisata ke Teaching Hotel dan Kitchen Lab.',
                'is_featured' => true,
            ],
            [
                'paket' => 'table-manner-teaching-hotel-tour',
                'judul' => 'Table Manner Fine Dining',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Peserta Table Manner & Teaching Hotel Tour mempraktikkan etika jamuan formal lima sajian.',
                'is_featured' => true,
            ],
            [
                'paket' => null,
                'judul' => 'Mockup Restaurant & Bar',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Restoran praktik dengan tata meja fine dining dan bar untuk latihan layanan makanan & minuman.',
                'is_featured' => false,
            ],
            [
                'paket' => 'junior-chef-cooking-pastry-class',
                'judul' => 'Junior Chef Cooking Class',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Keseruan peserta Junior Chef Cooking & Pastry Class mengolah hidangan bersama chef instruktur.',
                'is_featured' => false,
            ],
            [
                'paket' => 'hospitality-tourism-career-camp',
                'judul' => 'Career Camp & Hotel Tour',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Peserta Hospitality & Tourism Career Camp menginap dan belajar langsung di Teaching Hotel.',
                'is_featured' => false,
            ],
            [
                'paket' => null,
                'judul' => 'Kuliah Umum Hotel Bintang 5',
                'kategori' => 'event',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'General Manager hotel bintang lima berbagi pengalaman dan tips karier bersama mahasiswa.',
                'is_featured' => false,
            ],
            [
                'paket' => null,
                'judul' => 'Lab Komputer Reservasi',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Lab komputer dengan sistem reservasi tiket dan GDS untuk praktik Usaha Perjalanan Wisata.',
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            $tourPackageId = $item['paket'] !== null
                ? ($packageIds[$item['paket']] ?? null)
                : null;

            unset($item['paket']);

            Gallery::firstOrCreate(
                ['judul' => $item['judul']],
                array_merge($item, ['tour_package_id' => $tourPackageId])
            );
        }
    }
}
