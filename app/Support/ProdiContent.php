<?php

namespace App\Support;

use App\Models\ProgramStudi;

class ProdiContent
{
    public static function gelar(ProgramStudi $prodi): string
    {
        return match (strtoupper((string) $prodi->jenjang)) {
            'D4' => 'Sarjana Terapan Pariwisata (S.Tr.Par.)',
            'D3' => 'Ahli Madya Pariwisata (A.Md.Par.)',
            default => 'Ahli Madya Pariwisata',
        };
    }

    public static function masaStudi(ProgramStudi $prodi): string
    {
        return strtoupper((string) $prodi->jenjang) === 'D4'
            ? '8 semester (4 tahun)'
            : '6 semester (3 tahun)';
    }

    /**
     * @return array<int, array{tahap: string, judul: string, deskripsi: string, mata_kuliah: array<int, string>}>
     */
    public static function kurikulum(ProgramStudi $prodi): array
    {
        $slug = (string) $prodi->slug;

        $maps = [
            'manajemen-perhotelan' => [
                [
                    'tahap' => 'Semester 1–2',
                    'judul' => 'Fondasi Perhotelan & Layanan Tamu',
                    'deskripsi' => 'Membangun pemahaman industri perhotelan, etika profesi, dan budaya layanan prima.',
                    'mata_kuliah' => ['Pengantar Industri Perhotelan', 'Etika Profesi & Keramahan', 'English for Hospitality', 'Sanitasi, Higiene & K3', 'Aplikasi Komputer Perkantoran'],
                ],
                [
                    'tahap' => 'Semester 3–4',
                    'judul' => 'Operasional Departemen Hotel',
                    'deskripsi' => 'Praktik langsung di Teaching Hotel untuk seluruh departemen operasional utama.',
                    'mata_kuliah' => ['Front Office Operation', 'Housekeeping Operation', 'Food & Beverage Service', 'Food & Beverage Product', 'Simulasi Hotel (Teaching Hotel)'],
                ],
                [
                    'tahap' => 'Semester 5–6',
                    'judul' => 'Manajemen & Bisnis Perhotelan',
                    'deskripsi' => 'Mengembangkan kompetensi manajerial, analitis, dan kewirausahaan perhotelan.',
                    'mata_kuliah' => ['Manajemen SDM Perhotelan', 'Akuntansi & Keuangan Hotel', 'Revenue & Yield Management', 'Digital Marketing Perhotelan', 'Kewirausahaan Hospitality'],
                ],
                [
                    'tahap' => 'Semester 7–8',
                    'judul' => 'Magang Industri & Proyek Akhir',
                    'deskripsi' => 'Magang bersama mitra hotel bintang lima dan penyusunan proyek akhir terapan.',
                    'mata_kuliah' => ['Magang Industri (6 Bulan)', 'Metodologi Penelitian Terapan', 'Proyek Akhir / Business Plan', 'Sertifikasi Kompetensi BNSP'],
                ],
            ],
            'usaha-perjalanan-wisata' => [
                [
                    'tahap' => 'Semester 1–2',
                    'judul' => 'Fondasi Kepariwisataan',
                    'deskripsi' => 'Pengenalan destinasi, geografi pariwisata, dan komunikasi profesional.',
                    'mata_kuliah' => ['Pengantar Pariwisata', 'Geografi & Destinasi Wisata', 'Komunikasi Pariwisata', 'English for Tourism', 'Pengantar Bisnis Travel'],
                ],
                [
                    'tahap' => 'Semester 3–4',
                    'judul' => 'Operasi Perjalanan & Reservasi',
                    'deskripsi' => 'Praktik reservasi tiket, penyusunan itinerary, dan simulasi travel agency.',
                    'mata_kuliah' => ['Ticketing & Reservasi Udara', 'Tour Planning & Itinerary', 'Travel Agency Operation', 'Pemanduan Wisata (Tour Guiding)', 'Sistem Reservasi GDS'],
                ],
                [
                    'tahap' => 'Semester 5–6',
                    'judul' => 'Bisnis Travel, Destinasi & MICE',
                    'deskripsi' => 'Menghadirkan kompetensi bisnis perjalanan, event, dan pemasaran destinasi digital.',
                    'mata_kuliah' => ['Manajemen MICE', 'Digital Tourism Marketing', 'Hukum & Regulasi Pariwisata', 'Kewirausahaan Travel', 'Travel Cost & Budgeting'],
                ],
                [
                    'tahap' => 'Semester 7–8',
                    'judul' => 'Magang Industri & Proyek Akhir',
                    'deskripsi' => 'Pengalaman kerja nyata di agen travel, maskapai, dan pengelola destinasi.',
                    'mata_kuliah' => ['Magang Industri (6 Bulan)', 'Metodologi Penelitian Terapan', 'Proyek Akhir Paket Perjalanan', 'Sertifikasi Kompetensi BNSP'],
                ],
            ],
            'seni-kuliner' => [
                [
                    'tahap' => 'Semester 1',
                    'judul' => 'Dasar Kuliner & Higiene',
                    'deskripsi' => 'Membangun disiplin dapur profesional dan pemahaman bahan pangan.',
                    'mata_kuliah' => ['Sanitasi & Keselamatan Makanan', 'Pengenalan Bahan Pangan', 'Basic Knife Skills', 'English for Culinary', 'Keselamatan Kerja Dapur'],
                ],
                [
                    'tahap' => 'Semester 2',
                    'judul' => 'Teknik Dasar Pengolahan',
                    'deskripsi' => 'Teknik memasak dasar, bakery, pastry, serta pengendalian biaya makanan.',
                    'mata_kuliah' => ['Basic Cooking', 'Bakery & Pastry Dasar', 'Nutrisi & Gizi Kuliner', 'Food Cost Control', 'Table Manner & Plating'],
                ],
                [
                    'tahap' => 'Semester 3–4',
                    'judul' => 'Keahlian Spesialisasi Kuliner',
                    'deskripsi' => 'Pendalaman masakan Nusantara, Asia, dan Barat termasuk pastry lanjutan.',
                    'mata_kuliah' => ['Indonesian Cuisine', 'Western Cuisine', 'Asian Cuisine', 'Pastry & Confectionery', 'Food Styling & Photography'],
                ],
                [
                    'tahap' => 'Semester 5–6',
                    'judul' => 'Magang Industri & Karya Kuliner',
                    'deskripsi' => 'Magang di hotel dan restoran, dilanjutkan karya akhir produk kuliner.',
                    'mata_kuliah' => ['Magang Industri (6 Bulan)', 'Kewirausahaan Kuliner', 'Karya Akhir Produk', 'Sertifikasi Kompetensi BNSP'],
                ],
            ],
        ];

        if (isset($maps[$slug])) {
            return $maps[$slug];
        }

        // Kurikulum generik untuk program studi lain yang ditambahkan admin.
        return [
            [
                'tahap' => 'Semester 1–2',
                'judul' => 'Fondasi Vokasi & Pariwisata',
                'deskripsi' => 'Penguatan dasar keilmuan pariwisata, etika profesi, dan komunikasi.',
                'mata_kuliah' => ['Pengantar Pariwisata', 'Etika Profesi', 'Komunikasi Profesional', 'English for Tourism'],
            ],
            [
                'tahap' => 'Semester 3–4',
                'judul' => 'Kompetensi Inti Program Studi',
                'deskripsi' => 'Praktik keahlian sesuai bidang program studi di laboratorium kampus.',
                'mata_kuliah' => ['Praktik Keahlian Inti', 'Laboratorium Terapan', 'Manajemen Operasional', 'Layanan Pelanggan'],
            ],
            [
                'tahap' => strtoupper((string) $prodi->jenjang) === 'D4' ? 'Semester 5–6' : 'Semester 5',
                'judul' => 'Pengembangan Profesional & Kewirausahaan',
                'deskripsi' => 'Mengasah kemampuan manajerial, analitis, dan jiwa kewirausahaan.',
                'mata_kuliah' => ['Manajemen Bisnis Pariwisata', 'Digital Marketing', 'Kewirausahaan', 'Kepemimpinan Tim'],
            ],
            [
                'tahap' => strtoupper((string) $prodi->jenjang) === 'D4' ? 'Semester 7–8' : 'Semester 6',
                'judul' => 'Magang Industri & Proyek Akhir',
                'deskripsi' => 'Pengalaman industri dan penyelesaian karya akhir terapan.',
                'mata_kuliah' => ['Magang Industri', 'Proyek Akhir', 'Sertifikasi Kompetensi'],
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, description: string, icon: string}>
     */
    public static function profilLulusan(ProgramStudi $prodi): array
    {
        $maps = [
            'manajemen-perhotelan' => [
                ['title' => 'Profesional Perhotelan Kompeten', 'description' => 'Menguasai operasional front office, housekeeping, dan food & beverage sesuai standar hotel bintang lima.', 'icon' => 'building'],
                ['title' => 'Pemimpin Layanan Prima', 'description' => 'Mampu mengambil keputusan cepat, memimpin tim, dan menghadirkan pengalaman tamu yang berkesan.', 'icon' => 'sparkles'],
                ['title' => 'Wirausaha Hospitality', 'description' => 'Mampu menyusun rencana bisnis, membaca peluang pasar, dan mengelola usaha perhotelan secara mandiri.', 'icon' => 'trending-up'],
                ['title' => 'Komunikator Global', 'description' => 'Berkomunikasi profesional dalam bahasa Inggris dan adaptif terhadap budaya tamu internasional.', 'icon' => 'globe'],
            ],
            'usaha-perjalanan-wisata' => [
                ['title' => 'Perencana Perjalanan', 'description' => 'Menyusun itinerary, paket wisata, dan anggaran perjalanan yang kreatif serta efisien.', 'icon' => 'map'],
                ['title' => 'Tour Leader & Pemandu', 'description' => 'Memimpin perjalanan rombongan dan menyampaikan narasi destinasi secara menarik dan informatif.', 'icon' => 'compass'],
                ['title' => 'Spesialis Tiketing & Reservasi', 'description' => 'Menguasai sistem reservasi, penetapan rute, dan layanan penerbangan secara akurat.', 'icon' => 'ticket'],
                ['title' => 'Pengembang Destinasi & MICE', 'description' => 'Merancang event, konferensi, dan promosi destinasi berbasis teknologi digital.', 'icon' => 'calendar'],
            ],
            'seni-kuliner' => [
                ['title' => 'Chef Profesional', 'description' => 'Menguasai teknik pengolahan, presentasi, dan manajemen dapur profesional.', 'icon' => 'utensils'],
                ['title' => 'Spesialis Pastry & Bakery', 'description' => 'Kreatif mengembangkan produk roti, kue, dan dessert dengan standar higiene tinggi.', 'icon' => 'sparkles'],
                ['title' => 'Pengembang Produk Kuliner', 'description' => 'Mampu menciptakan resep, menghitung biaya, dan mengemas produk siap jual.', 'icon' => 'lightbulb'],
                ['title' => 'Wirausaha Kuliner', 'description' => 'Siap mengelola bisnis restoran, kafe, katering, atau usaha kuliner mandiri.', 'icon' => 'trending-up'],
            ],
        ];

        if (isset($maps[(string) $prodi->slug])) {
            return $maps[(string) $prodi->slug];
        }

        $jenjang = strtoupper((string) $prodi->jenjang) === 'D4' ? 'Sarjana Terapan' : 'Ahli Madya';

        return [
            ['title' => 'Tenaga Vokasi Profesional', 'description' => "Lulusan {$jenjang} yang kompeten dan siap kerja di bidang {$prodi->nama}.", 'icon' => 'briefcase'],
            ['title' => 'Problem Solver Adaptif', 'description' => 'Mampu beradaptasi dengan teknologi dan dinamika industri pariwisata terkini.', 'icon' => 'lightbulb'],
            ['title' => 'Pelayanan Berbudaya', 'description' => 'Menjunjung keramahan, etika, dan kearifan lokal dalam setiap layanan.', 'icon' => 'heart'],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function prospekList(ProgramStudi $prodi): array
    {
        $fromData = Format::lines($prodi->prospek_karier);

        if ($fromData !== []) {
            // Dukung pemisah koma/titik koma apabila data disimpan dalam satu baris.
            $expanded = [];
            foreach ($fromData as $item) {
                foreach (preg_split('/\s*[;,]\s*/u', $item) ?: [] as $part) {
                    $part = trim($part);
                    if ($part !== '') {
                        $expanded[] = $part;
                    }
                }
            }

            if ($expanded !== []) {
                return array_values(array_unique($expanded));
            }
        }

        $maps = [
            'manajemen-perhotelan' => [
                'Front Office Manager', 'Housekeeping Manager', 'Food & Beverage Manager',
                'Revenue Manager', 'Guest Relations Officer', 'Hotel General Manager',
                'Event & Banquet Coordinator', 'Wirausaha Hotel / Homestay',
            ],
            'usaha-perjalanan-wisata' => [
                'Travel Consultant', 'Tour Planner', 'Ticketing & Reservation Officer',
                'Tour Leader / Pemandu Wisata', 'MICE Coordinator', 'Destination Marketing Officer',
                'Travel Entrepreneur', 'Airline Ground Staff',
            ],
            'seni-kuliner' => [
                'Commis Chef', 'Demi Chef', 'Pastry Chef', 'Garde Manger',
                'F&B Supervisor', 'Food Product Developer', 'Catering Manager', 'Wirausaha Kuliner',
            ],
        ];

        return $maps[(string) $prodi->slug] ?? [
            'Profesional di industri pariwisata dan perhotelan',
            'Koordinator operasional layanan',
            'Wirausaha mandiri bidang kepariwisataan',
            'Staf pengembangan destinasi dan event',
        ];
    }
}
