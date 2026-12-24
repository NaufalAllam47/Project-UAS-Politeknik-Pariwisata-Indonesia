<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $prodiIds = ProgramStudi::query()->pluck('id', 'slug');

        $items = [
            [
                'prodi' => 'manajemen-perhotelan',
                'nama' => 'Teaching Hotel & Lobby Praktik',
                'kategori' => 'Akomodasi',
                'deskripsi' => 'Hotel praktik dengan kamar tamu, lobby, dan area resepsionis untuk simulasi layanan tamu sesungguhnya.',
                'gambar_path' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'prodi' => 'manajemen-perhotelan',
                'nama' => 'Front Office Simulator',
                'kategori' => 'Akomodasi',
                'deskripsi' => 'Laboratorium operasional resepsionis dengan sistem properti, komunikasi telepon, dan penanganan keluhan tamu.',
                'gambar_path' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'prodi' => 'manajemen-perhotelan',
                'nama' => 'Mockup Restaurant & Bar',
                'kategori' => 'Food & Beverage',
                'deskripsi' => 'Restoran simulasi dan bar untuk praktik table manner, food & beverage service, serta mixology dasar.',
                'gambar_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'prodi' => 'seni-kuliner',
                'nama' => 'Kitchen Lab & Pastry',
                'kategori' => 'Kuliner',
                'deskripsi' => 'Dapur praktik berstandar higiene dengan stasiun pastry, bakery, dan hot kitchen untuk kelas kuliner.',
                'gambar_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'prodi' => 'usaha-perjalanan-wisata',
                'nama' => 'Lab Komputer Reservasi & GDS',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Lab komputer dengan perangkat lunak reservasi tiket, itinerary digital, dan simulasi global distribution system.',
                'gambar_path' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'prodi' => 'usaha-perjalanan-wisata',
                'nama' => 'Travel Agency Lab',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Kantor travel simulasi untuk praktik konsultasi perjalanan, penyusunan paket wisata, dan layanan pelanggan.',
                'gambar_path' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($items as $item) {
            $programStudiId = $prodiIds[$item['prodi']] ?? null;

            if (! $programStudiId) {
                continue;
            }

            Fasilitas::firstOrCreate(
                [
                    'program_studi_id' => $programStudiId,
                    'nama' => $item['nama'],
                ],
                [
                    'kategori' => $item['kategori'],
                    'deskripsi' => $item['deskripsi'],
                    'gambar_path' => $item['gambar_path'],
                ]
            );
        }
    }
}
