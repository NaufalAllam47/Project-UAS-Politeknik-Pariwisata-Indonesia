<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Support\DemoContent;
use App\Support\Format;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $settings = SiteSettings::all();

        if ($this->hasTable('program_studis')) {
            $prodis = ProgramStudi::query()
                ->where('is_active', true)
                ->orderBy('nama')
                ->get();
        } else {
            $prodis = DemoContent::prodis();
        }

        $sejarahParagraphs = Format::paragraphs($settings['sejarah'] ?? '');
        $sambutanParagraphs = Format::paragraphs($settings['sambutan_direktur'] ?? '');
        $misiList = Format::lines($settings['misi'] ?? '');
        $visi = $settings['visi'] ?? '';

        $struktur = [
            [
                'level' => 1,
                'nama' => 'Direktur',
                'jabatan' => $settings['nama_direktur'] ?? 'Direktur Politeknik Pariwisata Indonesia',
                'icon' => 'award',
            ],
            [
                'level' => 2,
                'nama' => 'Wakil Direktur I',
                'jabatan' => 'Bidang Akademik',
                'icon' => 'book-open',
            ],
            [
                'level' => 2,
                'nama' => 'Wakil Direktur II',
                'jabatan' => 'Bidang Umum & Keuangan',
                'icon' => 'building',
            ],
            [
                'level' => 2,
                'nama' => 'Wakil Direktur III',
                'jabatan' => 'Bidang Kemahasiswaan & Kerja Sama',
                'icon' => 'users',
            ],
            [
                'level' => 3,
                'nama' => 'Kepala Program Studi',
                'jabatan' => 'Manajemen Perhotelan · Usaha Perjalanan Wisata · Seni Kuliner',
                'icon' => 'graduation-cap',
            ],
            [
                'level' => 3,
                'nama' => 'Bagian Akademik & Penjaminan Mutu',
                'jabatan' => 'Layanan akademik, SPMI, dan akreditasi',
                'icon' => 'clipboard-check',
            ],
            [
                'level' => 3,
                'nama' => 'Career Development Center (CDC)',
                'jabatan' => 'Magang industri, karier, dan alumni',
                'icon' => 'briefcase',
            ],
            [
                'level' => 3,
                'nama' => 'Humas & Kerja Sama',
                'jabatan' => 'Informasi publik dan kemitraan industri',
                'icon' => 'megaphone',
            ],
        ];

        return view('profil', compact(
            'settings',
            'prodis',
            'sejarahParagraphs',
            'sambutanParagraphs',
            'misiList',
            'visi',
            'struktur'
        ));
    }
}
