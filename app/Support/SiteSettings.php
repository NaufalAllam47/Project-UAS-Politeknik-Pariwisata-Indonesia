<?php

namespace App\Support;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSettings
{
    /**
     * Cache pengaturan per request agar tidak query berulang kali.
     *
     * @var array<string, string>|null
     */
    protected static ?array $cache = null;

    protected static ?int $cacheKey = null;

    /**
     * Nilai bawaan situs apabila tabel pengaturans belum tersedia
     * atau kunci tertentu belum diisi oleh admin.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Politeknik Pariwisata Indonesia',
            'site_short_name' => 'Poltekpar Indonesia',
            'site_tagline' => 'Wujudkan Karier Global di Industri Pariwisata & Perhotelan',
            'site_description' => 'Politeknik Pariwisata Indonesia adalah perguruan tinggi vokasi pariwisata dengan Teaching Hotel, laboratorium praktik berstandar industri, dan jaringan mitra global.',
            'alamat_kampus' => 'Jl. Pariwisata Raya No. 45, Nusa Dua, Badung, Bali 80363',
            'nomor_wa_humas' => '6281234567890',
            'email_resmi' => 'humas@poltekpar.ac.id',
            'jam_layanan' => 'Senin – Jumat, 08.00 – 16.00 WITA',
            'link_siakad' => 'https://siakad.poltekpar.ac.id',
            'link_pmb' => '',
            'maps_embed_url' => 'https://www.google.com/maps?q=Nusa+Dua,+Badung,+Bali&output=embed',
            'instagram_url' => 'https://www.instagram.com/',
            'facebook_url' => 'https://www.facebook.com/',
            'youtube_url' => 'https://www.youtube.com/',
            'foto_direktur' => '',
            'nama_direktur' => 'Dr. I Wayan Adi Suarta, M.Par.',
            'jabatan_direktur' => 'Direktur Politeknik Pariwisata Indonesia',
            'sejarah' => "Politeknik Pariwisata Indonesia berdiri pada tahun 1992 sebagai jawaban atas kebutuhan tenaga kerja vokasi yang kompeten di sektor perhotelan, pariwisata, dan kuliner. Berawal dari satu program diklat perhotelan, kampus kami tumbuh menjadi institusi pendidikan tinggi vokasi yang dipercaya industri nasional maupun internasional.\n\nDengan dukungan Teaching Hotel, dapur praktik berstandar HACCP, dan kemitraan dengan puluhan hotel bintang lima serta maskapai penerbangan, kami menghadirkan pengalaman belajar yang nyata: belajar di kampus, berpraktik di industri, dan siap berkarya secara global.\n\nHingga hari ini, lebih dari 12.000 alumni telah berkarier di berbagai destinasi wisata dunia, membawa nama baik pariwisata Indonesia.",
            'visi' => 'Menjadi institusi pendidikan tinggi vokasi pariwisata unggul di Asia Tenggara yang menghasilkan SDM pariwisata berdaya saing global, berkarakter, dan berwawasan keberlanjutan.',
            'misi' => "Menyelenggarakan pendidikan vokasi pariwisata yang adaptif terhadap perkembangan industri dan teknologi.\nMengembangkan pembelajaran berbasis praktik melalui Teaching Hotel dan laboratorium standar industri.\nMemperkuat kemitraan strategis dengan industri perhotelan, perjalanan wisata, kuliner, dan event nasional maupun internasional.\nMendorong riset terapan dan pengabdian masyarakat yang berdampak bagi pariwisata berkelanjutan.\nMenumbuhkan karakter profesional, beretika, dan berjiwa wirausaha pada seluruh peserta didik.",
            'sambutan_direktur' => "Selamat datang di Politeknik Pariwisata Indonesia. Terima kasih telah meluangkan waktu untuk mengenal lebih dekat kampus vokasi yang kami bangun dengan penuh dedikasi.\n\nKami percaya bahwa industri pariwisata adalah industri manusia: industri yang menghadirkan keramahan, ketelitian, dan kehangatan. Oleh karena itu, seluruh proses pembelajaran di kampus kami dirancang tidak hanya untuk mengasah kompetensi teknis, tetapi juga membentuk karakter profesional yang siap bersaing di panggung global.\n\nMelalui Teaching Hotel, kelas kuliner, simulasi travel, serta program magang bersama mitra industri terkemuka, mahasiswa kami belajar langsung dari praktik terbaik. Kami mengundang para calon mahasiswa dan orang tua untuk bergabung menjadi bagian dari perjalanan ini.\n\nSalam hangat,\nDr. I Wayan Adi Suarta, M.Par.",
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        $requestKey = spl_object_id(request());

        if (self::$cache !== null && self::$cacheKey === $requestKey) {
            return self::$cache;
        }

        $values = [];

        try {
            if (Schema::hasTable('pengaturans')) {
                $values = Pengaturan::query()->pluck('nilai', 'kunci')->all();
            }
        } catch (Throwable $e) {
            report($e);
        }

        $values = array_filter(
            $values,
            static fn ($value) => $value !== null && $value !== ''
        );

        self::$cache = array_merge(self::defaults(), $values);
        self::$cacheKey = $requestKey;

        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    public static function flush(): void
    {
        self::$cache = null;
        self::$cacheKey = null;
    }
}
