<?php

namespace App\Support;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\JadwalPmb;
use App\Models\MitraIndustri;
use App\Models\ProgramStudi;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Data demo untuk pratinjau frontend ketika tabel database belum tersedia.
 * Ketika tabel sudah ada, seluruh controller membaca data dari database.
 */
class DemoContent
{
    /**
     * @param  class-string<Model>  $class
     * @param  array<string, mixed>  $attributes
     */
    protected static function make(string $class, array $attributes): Model
    {
        /** @var Model $model */
        $model = new $class;
        $model->forceFill($attributes);

        return $model;
    }

    /**
     * @return Collection<int, ProgramStudi>
     */
    public static function prodis(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $packageCounts = [
            'manajemen-perhotelan' => 2,
            'usaha-perjalanan-wisata' => 1,
            'seni-kuliner' => 1,
        ];

        $items = collect([
            [
                'id' => 1,
                'nama' => 'Manajemen Perhotelan',
                'slug' => 'manajemen-perhotelan',
                'jenjang' => 'D4',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Program studi vokasi jenjang Sarjana Terapan yang menyiapkan pemimpin operasional hotel melalui pembelajaran di Teaching Hotel dan kemitraan dengan jaringan hotel bintang lima nasional serta internasional.',
                'prospek_karier' => "Front Office Manager\nHousekeeping Manager\nFood & Beverage Manager\nRevenue Manager\nGuest Relations Officer\nHotel General Manager",
                'is_active' => true,
                'gambar_path' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'id' => 2,
                'nama' => 'Usaha Perjalanan Wisata',
                'slug' => 'usaha-perjalanan-wisata',
                'jenjang' => 'D4',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Membentuk perencana perjalanan, tour leader, dan pengembang destinasi yang kreatif dengan penguasaan teknologi reservasi serta pemasaran wisata digital.',
                'prospek_karier' => "Travel Consultant\nTour Planner\nTicketing & Reservation Officer\nTour Leader / Pemandu Wisata\nMICE Coordinator\nTravel Entrepreneur",
                'is_active' => true,
                'gambar_path' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'id' => 3,
                'nama' => 'Seni Kuliner',
                'slug' => 'seni-kuliner',
                'jenjang' => 'D3',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Mengasah keahlian kuliner Nusantara, Asia, dan Barat dengan penguasaan teknik pastry, standar higiene, food styling, serta jiwa kewirausahaan kuliner.',
                'prospek_karier' => "Commis Chef\nDemi Chef\nPastry Chef\nGarde Manger\nF&B Supervisor\nWirausaha Kuliner",
                'is_active' => true,
                'gambar_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80',
            ],
        ])->map(function (array $data) use ($packageCounts) {
            $prodi = self::make(ProgramStudi::class, $data);
            $prodi->setAttribute('fasilitas_count', self::fasilitas()->where('program_studi_id', $prodi->id)->count());
            $prodi->setAttribute('tour_packages_count', $packageCounts[$prodi->slug] ?? 0);

            return $prodi;
        });

        return $items;
    }

    public static function findProdi(string $slug): ?ProgramStudi
    {
        return self::prodis()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Fasilitas>
     */
    public static function fasilitas(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $items = collect([
            [
                'id' => 1,
                'program_studi_id' => 1,
                'nama' => 'Teaching Hotel & Lobby Praktik',
                'kategori' => 'Akomodasi',
                'deskripsi' => 'Hotel praktik dengan kamar tamu, lobby, dan area resepsionis untuk simulasi layanan tamu sesungguhnya.',
                'gambar_path' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 2,
                'program_studi_id' => 1,
                'nama' => 'Front Office Simulator',
                'kategori' => 'Akomodasi',
                'deskripsi' => 'Laboratorium operasional resepsionis dengan sistem properti, komunikasi telepon, dan penanganan keluhan tamu.',
                'gambar_path' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 3,
                'program_studi_id' => 1,
                'nama' => 'Mockup Restaurant & Bar',
                'kategori' => 'Food & Beverage',
                'deskripsi' => 'Restoran simulasi dan bar untuk praktik table manner, food & beverage service, serta mixology dasar.',
                'gambar_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 4,
                'program_studi_id' => 3,
                'nama' => 'Kitchen Lab & Pastry',
                'kategori' => 'Kuliner',
                'deskripsi' => 'Dapur praktik berstandar higiene dengan stasiun pastry, bakery, dan hot kitchen untuk kelas kuliner.',
                'gambar_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 5,
                'program_studi_id' => 2,
                'nama' => 'Lab Komputer Reservasi & GDS',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Lab komputer dengan perangkat lunak reservasi tiket, itinerary digital, dan simulasi global distribution system.',
                'gambar_path' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 6,
                'program_studi_id' => 2,
                'nama' => 'Travel Agency Lab',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Kantor travel simulasi untuk praktik konsultasi perjalanan, penyusunan paket wisata, dan layanan pelanggan.',
                'gambar_path' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80',
            ],
        ]);

        $items = $items
            ->map(fn (array $data) => self::make(Fasilitas::class, $data))
            ->values();

        return $items;
    }

    /**
     * @return Collection<int, TourPackage>
     */
    public static function tourPackages(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $prodis = self::prodis();

        $items = collect([
            [
                'id' => 1,
                'prodi_slug' => 'manajemen-perhotelan',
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
                'id' => 2,
                'prodi_slug' => 'seni-kuliner',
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
                'id' => 3,
                'prodi_slug' => 'manajemen-perhotelan',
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
                'id' => 4,
                'prodi_slug' => 'usaha-perjalanan-wisata',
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
        ])->map(function (array $data) use ($prodis) {
            $prodiSlug = $data['prodi_slug'];
            unset($data['prodi_slug']);

            $package = self::make(TourPackage::class, $data);

            if ($prodi = $prodis->firstWhere('slug', $prodiSlug)) {
                $package->setRelation('programStudi', $prodi);
            }

            $package->setRelation(
                'galleries',
                self::galleries()->where('tour_package_id', $package->id)->values()
            );

            return $package;
        });

        return $items;
    }

    public static function findTourPackage(string $slug): ?TourPackage
    {
        return self::tourPackages()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Gallery>
     */
    public static function galleries(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $items = collect([
            [
                'id' => 1,
                'tour_package_id' => null,
                'judul' => 'Lobby Teaching Hotel',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Area lobby Teaching Hotel yang digunakan mahasiswa untuk simulasi resepsionis dan penyambutan tamu.',
                'is_featured' => true,
            ],
            [
                'id' => 2,
                'tour_package_id' => null,
                'judul' => 'Praktik Front Office',
                'kategori' => 'praktik',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Mahasiswa Manajemen Perhotelan berlatih proses check-in tamu dengan standar layanan bintang lima.',
                'is_featured' => false,
            ],
            [
                'id' => 3,
                'tour_package_id' => 2,
                'judul' => 'Sesi Pastry Workshop',
                'kategori' => 'praktik',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Praktik pembuatan sourdough dan pastry bersama instruktur Kitchen Lab & Pastry.',
                'is_featured' => false,
            ],
            [
                'id' => 4,
                'tour_package_id' => null,
                'judul' => 'Wisuda Angkatan XXIV',
                'kategori' => 'event',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Momen kelulusan 420 mahasiswa vokasi pariwisata yang siap berkarya di industri global.',
                'is_featured' => false,
            ],
            [
                'id' => 5,
                'tour_package_id' => 3,
                'judul' => 'Dokumenter Kunjungan SMK Pariwisata',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'video',
                'file_path' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                'caption' => 'Cuplikan kegiatan kunjungan edukatif siswa SMK Pariwisata ke Teaching Hotel dan Kitchen Lab.',
                'is_featured' => true,
            ],
            [
                'id' => 6,
                'tour_package_id' => 1,
                'judul' => 'Table Manner Fine Dining',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Peserta Table Manner & Teaching Hotel Tour mempraktikkan etika jamuan formal lima sajian.',
                'is_featured' => true,
            ],
            [
                'id' => 7,
                'tour_package_id' => null,
                'judul' => 'Mockup Restaurant & Bar',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Restoran praktik dengan tata meja fine dining dan bar untuk latihan layanan makanan & minuman.',
                'is_featured' => false,
            ],
            [
                'id' => 8,
                'tour_package_id' => 2,
                'judul' => 'Junior Chef Cooking Class',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Keseruan peserta Junior Chef Cooking & Pastry Class mengolah hidangan bersama chef instruktur.',
                'is_featured' => false,
            ],
            [
                'id' => 9,
                'tour_package_id' => 3,
                'judul' => 'Career Camp & Hotel Tour',
                'kategori' => 'wisata_edukasi',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Peserta Hospitality & Tourism Career Camp menginap dan belajar langsung di Teaching Hotel.',
                'is_featured' => false,
            ],
            [
                'id' => 10,
                'tour_package_id' => null,
                'judul' => 'Kuliah Umum Hotel Bintang 5',
                'kategori' => 'event',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'General Manager hotel bintang lima berbagi pengalaman dan tips karier bersama mahasiswa.',
                'is_featured' => false,
            ],
            [
                'id' => 11,
                'tour_package_id' => null,
                'judul' => 'Lab Komputer Reservasi',
                'kategori' => 'fasilitas',
                'media_type' => 'image',
                'file_path' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Lab komputer dengan sistem reservasi tiket dan GDS untuk praktik Usaha Perjalanan Wisata.',
                'is_featured' => false,
            ],
        ]);

        $items = $items
            ->map(fn (array $data) => self::make(Gallery::class, $data))
            ->values();

        return $items;
    }

    /**
     * @return Collection<int, Berita>
     */
    public static function beritas(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $author = self::make(User::class, [
            'id' => 1,
            'name' => 'Tim Humas Poltekpar Indonesia',
            'email' => 'humas@poltekpar.ac.id',
            'role' => 'editor',
        ]);

        $items = collect([
            [
                'id' => 1,
                'user_id' => 1,
                'judul' => 'Pembukaan PMB Gelombang 1 Tahun 2027',
                'slug' => 'pembukaan-pmb-gelombang-1-2027',
                'kategori' => 'berita',
                'konten' => "Politeknik Pariwisata Indonesia resmi membuka Penerimaan Mahasiswa Baru (PMB) Gelombang 1 untuk tahun akademik 2027/2028. Pendaftaran dibuka mulai 1 November 2026 hingga 15 Januari 2027 melalui jalur prestasi akademik dan non-akademik.\n\nCalon mahasiswa dapat memilih tiga program studi unggulan: Manajemen Perhotelan (D4), Usaha Perjalanan Wisata (D4), dan Seni Kuliner (D3). Seluruh pendaftaran dilakukan secara online melalui portal PMB resmi kampus.\n\nKampus juga menyediakan beasiswa prestasi, KIP Kuliah, serta beasiswa kemitraan industri bagi pendaftar berprestasi. Informasi lengkap mengenai syarat, jadwal seleksi, dan biaya pendidikan dapat dilihat pada halaman PMB.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-10 09:00:00',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'judul' => 'Pengumuman Jadwal Ujian Tengah Semester Ganjil 2026/2027',
                'slug' => 'pengumuman-jadwal-uts-ganjil-2026-2027',
                'kategori' => 'pengumuman',
                'konten' => "Diberitahukan kepada seluruh mahasiswa Politeknik Pariwisata Indonesia bahwa Ujian Tengah Semester (UTS) semester ganjil 2026/2027 akan dilaksanakan pada 5–14 Januari 2027.\n\nMahasiswa diimbau untuk mengecek jadwal mata kuliah melalui SIAKAD masing-masing, memastikan tidak ada tunggakan administrasi, serta membawa kartu ujian dan kartu tanda mahasiswa selama ujian berlangsung.\n\nSegala perubahan jadwal akan diinformasikan melalui papan pengumuman akademik dan kanal resmi kampus.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-18 08:00:00',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'judul' => 'Wisuda Angkatan XXIV: 420 Lulusan Siap Berkarya Global',
                'slug' => 'wisuda-angkatan-xxiv-420-lulusan-siap-berkarya-global',
                'kategori' => 'berita',
                'konten' => "Sebanyak 420 lulusan Politeknik Pariwisata Indonesia resmi dikukuhkan pada prosesi Wisuda Angkatan XXIV yang berlangsung di aula utama kampus. Prosesi dihadiri oleh perwakilan industri mitra, orang tua, serta jajaran pimpinan kampus.\n\nDalam sambutannya, Direktur menyampaikan bahwa lebih dari 90 persen lulusan telah terserap bekerja di hotel, maskapai, agen travel, dan kapal pesiar dalam waktu enam bulan setelah kelulusan.\n\nWisuda tahun ini juga memberikan penghargaan kepada lulusan terbaik dari masing-masing program studi serta mahasiswa dengan prestasi kompetisi nasional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-05 10:00:00',
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'judul' => 'Kuliah Umum Manajemen Hotel Bintang 5',
                'slug' => 'kuliah-umum-manajemen-hotel-bintang-5',
                'kategori' => 'agenda',
                'konten' => "Program Studi Manajemen Perhotelan akan menyelenggarakan kuliah umum bertema Manajemen Hotel Bintang 5 pada Sabtu, 10 Januari 2027 pukul 09.00 WITA di Auditorium Kampus.\n\nKegiatan ini menghadirkan General Manager dari jaringan hotel internasional sebagai pembicara utama. Mahasiswa, alumni, dan siswa SMK pariwisata dipersilakan mengikuti kegiatan ini secara gratis dengan pendaftaran melalui panitia.\n\nPeserta akan mendapatkan wawasan mengenai standar layanan, manajemen pendapatan, hingga jalur karier di industri perhotelan global.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-20 07:30:00',
            ],
            [
                'id' => 5,
                'user_id' => 1,
                'judul' => 'Seleksi Internal Tim Barista & Mixology Nasional',
                'slug' => 'seleksi-internal-tim-barista-mixology-nasional',
                'kategori' => 'pengumuman',
                'konten' => "Dalam rangka persiapan kompetisi Barista & Mixology tingkat nasional 2027, kampus membuka seleksi internal bagi seluruh mahasiswa aktif.\n\nPendaftaran dibuka hingga 12 Januari 2027. Peserta akan melalui tahap seleksi teknik seduh, latte art, serta kreasi minuman mocktail bertema pariwisata Indonesia.\n\nTim terpilih akan mendapat pendampingan intensif dari instruktur F&B dan mewakili kampus pada ajang nasional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-15 13:00:00',
            ],
            [
                'id' => 6,
                'user_id' => 1,
                'judul' => 'Hospitality Career Expo 2027: Rekrutmen On-Campus',
                'slug' => 'hospitality-career-expo-2027-rekrutmen-on-campus',
                'kategori' => 'agenda',
                'konten' => "Career Development Center (CDC) Politeknik Pariwisata Indonesia akan menggelar Hospitality Career Expo 2027 pada 20–21 Februari 2027 di Gedung Serba Guna Kampus.\n\nLebih dari 30 perusahaan mitra dari sektor perhotelan, maskapai penerbangan, agen perjalanan, dan kapal pesiar akan membuka rekrutmen langsung di tempat.\n\nAcara ini terbuka bagi mahasiswa tingkat akhir dan alumni. Peserta diimbau membawa Curriculum Vitae terbaru serta berpakaian profesional.",
                'thumbnail_path' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1000&q=80',
                'published_at' => '2026-12-22 09:00:00',
            ],
        ])->map(function (array $data) use ($author) {
            $berita = self::make(Berita::class, $data);
            $berita->setRelation('user', $author);

            return $berita;
        });

        return $items;
    }

    public static function findBerita(string $slug): ?Berita
    {
        return self::beritas()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, JadwalPmb>
     */
    public static function jadwals(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $items = collect([
            [
                'id' => 1,
                'gelombang' => 'Gelombang 1',
                'jalur_masuk' => 'Jalur Prestasi',
                'tanggal_buka' => '2026-11-01',
                'tanggal_tutup' => '2027-01-15',
                'biaya_daftar' => 200000,
                'brosur_url' => '/brosur/brosur-pmb-2027.pdf',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'gelombang' => 'Gelombang 2',
                'jalur_masuk' => 'Jalur Reguler / Tes',
                'tanggal_buka' => '2027-01-20',
                'tanggal_tutup' => '2027-03-15',
                'biaya_daftar' => 250000,
                'brosur_url' => '/brosur/brosur-pmb-2027.pdf',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'gelombang' => 'Gelombang 3',
                'jalur_masuk' => 'Jalur Mandiri',
                'tanggal_buka' => '2027-04-01',
                'tanggal_tutup' => '2027-06-30',
                'biaya_daftar' => 300000,
                'brosur_url' => '/brosur/panduan-pendaftaran.pdf',
                'is_active' => true,
            ],
        ])->map(fn (array $data) => self::make(JadwalPmb::class, $data));

        return $items;
    }

    /**
     * @return Collection<int, MitraIndustri>
     */
    public static function mitras(): Collection
    {
        static $items = null;

        if ($items !== null) {
            return $items;
        }

        $items = collect([
            ['id' => 1, 'nama_perusahaan' => 'Accor Hotels', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://group.accor.com'],
            ['id' => 2, 'nama_perusahaan' => 'Marriott International', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.marriott.com'],
            ['id' => 3, 'nama_perusahaan' => 'Garuda Indonesia', 'sektor' => 'Maskapai Penerbangan', 'logo_path' => null, 'website_url' => 'https://www.garuda-indonesia.com'],
            ['id' => 4, 'nama_perusahaan' => 'Panorama JTB Tours', 'sektor' => 'Agen Perjalanan', 'logo_path' => null, 'website_url' => 'https://www.panoramajtb.com'],
            ['id' => 5, 'nama_perusahaan' => 'The Ritz-Carlton', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.ritzcarlton.com'],
            ['id' => 6, 'nama_perusahaan' => 'Singapore Airlines', 'sektor' => 'Maskapai Penerbangan', 'logo_path' => null, 'website_url' => 'https://www.singaporeair.com'],
            ['id' => 7, 'nama_perusahaan' => 'Bali Hospitality Group', 'sektor' => 'Perhotelan', 'logo_path' => null, 'website_url' => 'https://www.balihospitality.com'],
            ['id' => 8, 'nama_perusahaan' => 'Traveloka', 'sektor' => 'Teknologi Pariwisata', 'logo_path' => null, 'website_url' => 'https://www.traveloka.com'],
        ])->map(fn (array $data) => self::make(MitraIndustri::class, $data));

        return $items;
    }
}
