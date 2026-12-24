<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', 'humas@poltekpar.ac.id')->first()
            ?? User::query()->firstOrFail();

        $items = [
            [
                'judul' => 'Pembukaan PMB Gelombang 1 Tahun 2027',
                'slug' => 'pembukaan-pmb-gelombang-1-2027',
                'kategori' => 'berita',
                'konten' => "Politeknik Pariwisata Indonesia resmi membuka Penerimaan Mahasiswa Baru (PMB) Gelombang 1 untuk tahun akademik 2027/2028. Pendaftaran dibuka mulai 1 November 2026 hingga 15 Januari 2027 melalui jalur prestasi akademik dan non-akademik.\n\nCalon mahasiswa dapat memilih tiga program studi unggulan: Manajemen Perhotelan (D4), Usaha Perjalanan Wisata (D4), dan Seni Kuliner (D3). Seluruh pendaftaran dilakukan secara online melalui portal PMB resmi kampus.\n\nKampus juga menyediakan beasiswa prestasi, KIP Kuliah, serta beasiswa kemitraan industri bagi pendaftar berprestasi. Informasi lengkap mengenai syarat, jadwal seleksi, dan biaya pendidikan dapat dilihat pada halaman PMB.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-10 09:00:00',
            ],
            [
                'judul' => 'Pengumuman Jadwal Ujian Tengah Semester Ganjil 2026/2027',
                'slug' => 'pengumuman-jadwal-uts-ganjil-2026-2027',
                'kategori' => 'pengumuman',
                'konten' => "Diberitahukan kepada seluruh mahasiswa Politeknik Pariwisata Indonesia bahwa Ujian Tengah Semester (UTS) semester ganjil 2026/2027 akan dilaksanakan pada 5–14 Januari 2027.\n\nMahasiswa diimbau untuk mengecek jadwal mata kuliah melalui SIAKAD masing-masing, memastikan tidak ada tunggakan administrasi, serta membawa kartu ujian dan kartu tanda mahasiswa selama ujian berlangsung.\n\nSegala perubahan jadwal akan diinformasikan melalui papan pengumuman akademik dan kanal resmi kampus.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-18 08:00:00',
            ],
            [
                'judul' => 'Wisuda Angkatan XXIV: 420 Lulusan Siap Berkarya Global',
                'slug' => 'wisuda-angkatan-xxiv-420-lulusan-siap-berkarya-global',
                'kategori' => 'berita',
                'konten' => "Sebanyak 420 lulusan Politeknik Pariwisata Indonesia resmi dikukuhkan pada prosesi Wisuda Angkatan XXIV yang berlangsung di aula utama kampus. Prosesi dihadiri oleh perwakilan industri mitra, orang tua, serta jajaran pimpinan kampus.\n\nDalam sambutannya, Direktur menyampaikan bahwa lebih dari 90 persen lulusan telah terserap bekerja di hotel, maskapai, agen travel, dan kapal pesiar dalam waktu enam bulan setelah kelulusan.\n\nWisuda tahun ini juga memberikan penghargaan kepada lulusan terbaik dari masing-masing program studi serta mahasiswa dengan prestasi kompetisi nasional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-05 10:00:00',
            ],
            [
                'judul' => 'Kuliah Umum Manajemen Hotel Bintang 5',
                'slug' => 'kuliah-umum-manajemen-hotel-bintang-5',
                'kategori' => 'agenda',
                'konten' => "Program Studi Manajemen Perhotelan akan menyelenggarakan kuliah umum bertema Manajemen Hotel Bintang 5 pada Sabtu, 10 Januari 2027 pukul 09.00 WITA di Auditorium Kampus.\n\nKegiatan ini menghadirkan General Manager dari jaringan hotel internasional sebagai pembicara utama. Mahasiswa, alumni, dan siswa SMK pariwisata dipersilakan mengikuti kegiatan ini secara gratis dengan pendaftaran melalui panitia.\n\nPeserta akan mendapatkan wawasan mengenai standar layanan, manajemen pendapatan, hingga jalur karier di industri perhotelan global.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-20 07:30:00',
            ],
            [
                'judul' => 'Seleksi Internal Tim Barista & Mixology Nasional',
                'slug' => 'seleksi-internal-tim-barista-mixology-nasional',
                'kategori' => 'pengumuman',
                'konten' => "Dalam rangka persiapan kompetisi Barista & Mixology tingkat nasional 2027, kampus membuka seleksi internal bagi seluruh mahasiswa aktif.\n\nPendaftaran dibuka hingga 12 Januari 2027. Peserta akan melalui tahap seleksi teknik seduh, latte art, serta kreasi minuman mocktail bertema pariwisata Indonesia.\n\nTim terpilih akan mendapat pendampingan intensif dari instruktur F&B dan mewakili kampus pada ajang nasional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-15 13:00:00',
            ],
            [
                'judul' => 'Hospitality Career Expo 2027: Rekrutmen On-Campus',
                'slug' => 'hospitality-career-expo-2027-rekrutmen-on-campus',
                'kategori' => 'agenda',
                'konten' => "Career Development Center (CDC) Politeknik Pariwisata Indonesia akan menggelar Hospitality Career Expo 2027 pada 20–21 Februari 2027 di Gedung Serba Guna Kampus.\n\nLebih dari 30 perusahaan mitra dari sektor perhotelan, maskapai penerbangan, agen perjalanan, dan kapal pesiar akan membuka rekrutmen langsung di tempat.\n\nAcara ini terbuka bagi mahasiswa tingkat akhir dan alumni. Peserta diimbau membawa Curriculum Vitae terbaru serta berpakaian profesional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-22 09:00:00',
            ],
        ];

        foreach ($items as $item) {
            Berita::firstOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $author->id])
            );
        }
    }
}
