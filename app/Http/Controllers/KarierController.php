<?php

namespace App\Http\Controllers;

use App\Models\MitraIndustri;
use App\Support\DemoContent;
use App\Support\SiteSettings;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;

class KarierController extends Controller
{
    public function index(): View
    {
        if ($this->hasTable('mitra_industris')) {
            $mitras = MitraIndustri::query()
                ->orderBy('nama_perusahaan')
                ->get();
        } else {
            $mitras = DemoContent::mitras();
        }

        $layanan = [
            [
                'title' => 'Magang Industri',
                'icon' => 'briefcase',
                'description' => 'Penempatan magang 6 bulan di hotel, maskapai, agen travel, dan kapal pesiar mitra kampus dengan pendampingan dosen pembimbing.',
            ],
            [
                'title' => 'On-Campus Recruitment',
                'icon' => 'users',
                'description' => 'Rekrutmen langsung oleh HRD mitra industri di kampus untuk mahasiswa tingkat akhir dan alumni.',
            ],
            [
                'title' => 'Career Expo & Job Fair',
                'icon' => 'calendar',
                'description' => 'Ajang tahunan yang mempertemukan puluhan perusahaan pariwisata dengan talenta vokasi siap kerja.',
            ],
            [
                'title' => 'Tracer Study & Karier Alumni',
                'icon' => 'trending-up',
                'description' => 'Pemetaan karier lulusan serta layanan informasi lowongan kerja bagi alumni melalui Career Development Center.',
            ],
        ];

        $alurKerjasama = [
            ['step' => '01', 'title' => 'Ajukan Proposal', 'description' => 'Kirim profil perusahaan dan rencana kerja sama melalui email atau WhatsApp Humas.'],
            ['step' => '02', 'title' => 'Diskusi & Penjajakan', 'description' => 'Tim CDC dan program studi menjadwalkan diskusi kebutuhan magang, rekrutmen, atau proyek bersama.'],
            ['step' => '03', 'title' => 'Penandatanganan MoU', 'description' => 'Perjanjian kerja sama ditandatangani sebagai dasar pelaksanaan program.'],
            ['step' => '04', 'title' => 'Pelaksanaan & Evaluasi', 'description' => 'Program berjalan dengan monitoring berkala dan evaluasi capaian bersama.'],
        ];

        $faqs = [
            [
                'q' => 'Bagaimana cara perusahaan bergabung sebagai mitra industri?',
                'a' => 'Perusahaan dapat menghubungi Humas melalui WhatsApp atau email resmi dengan melampirkan profil singkat perusahaan. Tim kami akan menjadwalkan diskusi penjajakan kerja sama.',
            ],
            [
                'q' => 'Apakah kampus membuka program magang untuk mahasiswa?',
                'a' => 'Ya. Seluruh mahasiswa tingkat akhir mengikuti program magang industri minimal 6 bulan di mitra kampus atau perusahaan pilihan yang relevan dengan program studinya.',
            ],
            [
                'q' => 'Apakah alumni dapat memanfaatkan layanan CDC?',
                'a' => 'Tentu. Alumni dapat mengakses informasi lowongan, mengikuti career expo, serta berkonsultasi mengenai pengembangan karier melalui Career Development Center.',
            ],
        ];

        $settings = SiteSettings::all();
        $waKerjasama = WhatsApp::link('Halo Humas ' . $settings['site_name'] . ', kami ingin menjajaki kerja sama industri (magang/rekrutmen/kemitraan).');
        $emailKerjasama = 'mailto:' . ($settings['email_resmi'] ?? 'humas@poltekpar.ac.id') . '?subject=' . rawurlencode('Pengajuan Kerja Sama Industri');

        return view('karier', compact(
            'mitras',
            'layanan',
            'alurKerjasama',
            'faqs',
            'waKerjasama',
            'emailKerjasama'
        ));
    }
}
