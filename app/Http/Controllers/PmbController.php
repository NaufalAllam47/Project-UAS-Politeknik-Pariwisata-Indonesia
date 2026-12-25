<?php

namespace App\Http\Controllers;

use App\Models\JadwalPmb;
use App\Models\ProgramStudi;
use App\Support\DemoContent;
use App\Support\Media;
use App\Support\SiteSettings;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;

class PmbController extends Controller
{
    public function index(): View
    {
        $settings = SiteSettings::all();

        if ($this->hasTable('jadwal_pmbs')) {
            $jadwals = JadwalPmb::query()
                ->where('is_active', true)
                ->orderBy('tanggal_buka')
                ->get();
        } else {
            $jadwals = DemoContent::jadwals();
        }

        if ($this->hasTable('program_studis')) {
            $prodis = ProgramStudi::query()
                ->where('is_active', true)
                ->orderBy('nama')
                ->get();
        } else {
            $prodis = DemoContent::prodis();
        }

        $jalurs = [
            [
                'title' => 'Jalur Prestasi',
                'icon' => 'award',
                'description' => 'Untuk pendaftar dengan prestasi akademik maupun non-akademik tingkat kabupaten, provinsi, nasional, atau internasional.',
                'requirements' => ['Rapor semester 1–5', 'Sertifikat prestasi', 'Nilai rata-rata minimal 80'],
            ],
            [
                'title' => 'Jalur Reguler / Tes',
                'icon' => 'clipboard-check',
                'description' => 'Terbuka bagi lulusan SMA/SMK/MA sederajat yang mengikuti tes potensi akademik dan wawancara minat bakat.',
                'requirements' => ['Ijazah / SKL', 'Tes potensi akademik', 'Wawancara & tes minat'],
            ],
            [
                'title' => 'Jalur Mandiri',
                'icon' => 'sparkles',
                'description' => 'Kesempatan terakhir bergabung melalui seleksi mandiri kampus dengan kuota terbatas pada setiap program studi.',
                'requirements' => ['Ijazah / SKL', 'Rapor semester 1–5', 'Seleksi berkas & wawancara'],
            ],
        ];

        $syaratDokumen = [
            'Salinan ijazah SMA/SMK/MA atau Surat Keterangan Lulus (SKL)',
            'Salinan rapor semester 1–5 yang dilegalisasi',
            'Salinan Kartu Tanda Penduduk (KTP) dan Kartu Keluarga (KK)',
            'Pasfoto berwarna terbaru ukuran 3×4 dengan latar merah',
            'Sertifikat prestasi atau piagam pendukung (jika ada)',
            'Surat keterangan sehat dari dokter',
        ];

        $alurPendaftaran = [
            ['step' => '01', 'title' => 'Isi Formulir Online', 'description' => 'Lengkapi data diri, pilih gelombang, dan tentukan program studi melalui formulir pendaftaran di situs ini.'],
            ['step' => '02', 'title' => 'Terima Nomor Pendaftaran', 'description' => 'Simpan nomor pendaftaran unik yang tampil setelah formulir berhasil dikirim untuk komunikasi dengan tim PMB.'],
            ['step' => '03', 'title' => 'Verifikasi Data & Biaya', 'description' => 'Tim PMB menghubungi Anda melalui WhatsApp atau email untuk verifikasi dokumen dan informasi biaya pendaftaran.'],
            ['step' => '04', 'title' => 'Ikuti Seleksi', 'description' => 'Cek jadwal tes potensi akademik, wawancara, atau verifikasi prestasi sesuai gelombang yang dipilih.'],
            ['step' => '05', 'title' => 'Pengumuman & Registrasi', 'description' => 'Pantau hasil seleksi dan lakukan registrasi ulang sesuai ketentuan kampus.'],
        ];

        $biayaMap = [
            'manajemen-perhotelan' => ['biaya_kuliah' => 6500000, 'biaya_masuk' => 3500000],
            'usaha-perjalanan-wisata' => ['biaya_kuliah' => 5800000, 'biaya_masuk' => 3200000],
            'seni-kuliner' => ['biaya_kuliah' => 4500000, 'biaya_masuk' => 2800000],
        ];

        $biaya = $prodis->map(function (ProgramStudi $prodi) use ($biayaMap) {
            $default = strtoupper((string) $prodi->jenjang) === 'D4'
                ? ['biaya_kuliah' => 5500000, 'biaya_masuk' => 3000000]
                : ['biaya_kuliah' => 4200000, 'biaya_masuk' => 2500000];

            $fee = $biayaMap[$prodi->slug] ?? $default;

            return [
                'nama' => $prodi->nama,
                'jenjang' => $prodi->jenjang,
                'akreditasi' => $prodi->akreditasi,
                'slug' => $prodi->slug,
                'biaya_kuliah' => $fee['biaya_kuliah'],
                'biaya_masuk' => $fee['biaya_masuk'],
            ];
        });

        $beasiswas = [
            [
                'title' => 'KIP Kuliah',
                'icon' => 'graduation-cap',
                'description' => 'Bantuan biaya pendidikan bagi mahasiswa berprestasi dari keluarga kurang mampu secara ekonomi.',
                'benefit' => 'Keringanan biaya kuliah + bantuan biaya hidup',
            ],
            [
                'title' => 'Beasiswa Prestasi',
                'icon' => 'award',
                'description' => 'Diberikan kepada calon mahasiswa dengan prestasi akademik atau non-akademik menonjol.',
                'benefit' => 'Potongan UKT hingga 100% pada semester awal',
            ],
            [
                'title' => 'Beasiswa Mitra Industri',
                'icon' => 'handshake',
                'description' => 'Program kerja sama dengan hotel dan perusahaan pariwisata untuk pembinaan karier sejak dini.',
                'benefit' => 'Ikatan kerja & dukungan biaya pendidikan',
            ],
        ];

        $faqs = [
            [
                'q' => 'Apa saja jalur masuk Politeknik Pariwisata Indonesia?',
                'a' => 'Tersedia tiga jalur masuk: Jalur Prestasi untuk pendaftar berprestasi, Jalur Reguler/Tes untuk jalur seleksi umum, serta Jalur Mandiri dengan kuota terbatas. Setiap jalur memiliki jadwal gelombang yang berbeda.',
            ],
            [
                'q' => 'Apa syarat utama pendaftaran PMB?',
                'a' => 'Calon mahasiswa harus lulusan SMA/SMK/MA sederajat, melampirkan ijazah atau SKL, rapor semester 1–5, salinan KTP dan KK, pasfoto terbaru, serta sertifikat prestasi pendukung bila ada.',
            ],
            [
                'q' => 'Bagaimana cara mendaftar online?',
                'a' => 'Klik tombol "Daftar Online" pada halaman ini untuk membuka formulir pendaftaran online. Lengkapi data diri, pilih gelombang dan program studi, lalu kirim. Anda akan memperoleh nomor pendaftaran yang dapat digunakan untuk komunikasi dengan tim PMB.',
            ],
            [
                'q' => 'Kapan jadwal seleksi dilaksanakan?',
                'a' => 'Jadwal seleksi mengikuti gelombang yang dipilih. Rincian tanggal buka, tanggal tutup, dan biaya pendaftaran dapat dilihat pada bagian Jadwal PMB di halaman ini.',
            ],
            [
                'q' => 'Apakah tersedia beasiswa?',
                'a' => 'Ya. Kampus menyediakan KIP Kuliah, Beasiswa Prestasi, dan Beasiswa Mitra Industri. Informasi dan persyaratan lengkap dapat ditanyakan kepada Humas melalui WhatsApp atau email resmi.',
            ],
            [
                'q' => 'Di mana saya dapat mengunduh brosur PMB?',
                'a' => 'Brosur PMB dalam format PDF dapat diunduh langsung melalui tombol unduh brosur pada tabel jadwal gelombang di halaman ini.',
            ],
        ];

        $brosurUrl = asset('brosur/brosur-pmb-2027.pdf');
        if ($jadwals->isNotEmpty() && ! empty($jadwals->first()->brosur_url)) {
            $brosurUrl = Media::url($jadwals->first()->brosur_url, 'brosur/brosur-pmb-2027.pdf');
        }

        $linkPmb = route('pmb.daftar.form');
        $waKonsultasi = WhatsApp::link('Halo Humas ' . $settings['site_name'] . ', saya ingin bertanya tentang pendaftaran PMB tahun akademik 2027/2028.');

        return view('pmb', compact(
            'jadwals',
            'prodis',
            'jalurs',
            'syaratDokumen',
            'alurPendaftaran',
            'biaya',
            'beasiswas',
            'faqs',
            'brosurUrl',
            'linkPmb',
            'waKonsultasi'
        ));
    }
}
