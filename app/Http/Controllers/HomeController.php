<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Gallery;
use App\Models\MitraIndustri;
use App\Models\ProgramStudi;
use App\Models\TourPackage;
use App\Support\DemoContent;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        if ($this->hasTable('program_studis')) {
            $prodis = ProgramStudi::query()
                ->where('is_active', true)
                ->withCount(['fasilitas', 'tourPackages'])
                ->orderBy('nama')
                ->limit(3)
                ->get();
        } else {
            $prodis = DemoContent::prodis()->take(3)->values();
        }

        if ($this->hasTable('tour_packages')) {
            $packages = TourPackage::query()
                ->where('is_active', true)
                ->with('programStudi')
                ->orderBy('harga')
                ->limit(3)
                ->get();
        } else {
            $packages = DemoContent::tourPackages()->take(3)->values();
        }

        if ($this->hasTable('galleries')) {
            $galleries = Gallery::query()
                ->orderByDesc('is_featured')
                ->latest('id')
                ->limit(6)
                ->get();
        } else {
            $galleries = DemoContent::galleries()
                ->sortByDesc('is_featured')
                ->take(6)
                ->values();
        }

        if ($this->hasTable('beritas')) {
            $beritas = Berita::query()
                ->published()
                ->with('user')
                ->latest('published_at')
                ->limit(3)
                ->get();
        } else {
            $beritas = DemoContent::beritas()
                ->sortByDesc('published_at')
                ->take(3)
                ->values();
        }

        if ($this->hasTable('mitra_industris')) {
            $mitras = MitraIndustri::query()
                ->orderBy('nama_perusahaan')
                ->limit(8)
                ->get();
        } else {
            $mitras = DemoContent::mitras();
        }

        $stats = [
            [
                'value' => '92%',
                'label' => 'Lulusan Terserap Kerja',
                'description' => 'Bekerja di hotel, maskapai, dan agen travel dalam 6 bulan setelah lulus.',
                'icon' => 'briefcase',
            ],
            [
                'value' => '50+',
                'label' => 'Mitra Industri Global',
                'description' => 'Jaringan hotel bintang lima, maskapai, dan perusahaan perjalanan.',
                'icon' => 'globe',
            ],
            [
                'value' => 'Unggul',
                'label' => 'Akreditasi Institusi',
                'description' => 'Terakreditasi Unggul oleh BAN-PT dengan standar vokasi pariwisata.',
                'icon' => 'award',
            ],
            [
                'value' => '12+',
                'label' => 'Fasilitas Praktik',
                'description' => 'Teaching Hotel, kitchen lab, mockup restaurant, dan lab reservasi.',
                'icon' => 'building',
            ],
        ];

        return view('home', compact('prodis', 'packages', 'galleries', 'beritas', 'mitras', 'stats'));
    }
}
