<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\JadwalPmb;
use App\Models\MitraIndustri;
use App\Models\PendaftarPmb;
use App\Models\PesanKontak;
use App\Models\ProgramStudi;
use App\Models\TourPackage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = (bool) $request->user()?->isAdmin();

        $stats = [
            [
                'label' => 'Total Program Studi',
                'value' => ProgramStudi::query()->count(),
                'meta' => ProgramStudi::query()->where('is_active', true)->count() . ' aktif',
                'icon' => 'graduation-cap',
                'tone' => 'navy',
            ],
            [
                'label' => 'Paket Wisata Aktif',
                'value' => TourPackage::query()->where('is_active', true)->count(),
                'meta' => 'dari ' . TourPackage::query()->count() . ' paket',
                'icon' => 'compass',
                'tone' => 'gold',
            ],
            [
                'label' => 'Total Galeri',
                'value' => Gallery::query()->count(),
                'meta' => Gallery::query()->where('is_featured', true)->count() . ' unggulan',
                'icon' => 'photo',
                'tone' => 'green',
            ],
            [
                'label' => 'Pesan Kontak Baru',
                'value' => PesanKontak::query()->where('status', 'baru')->count(),
                'meta' => 'dari ' . PesanKontak::query()->count() . ' pesan',
                'icon' => 'inbox',
                'tone' => 'red',
            ],
        ];

        $ringkasan = [
            [
                'label' => 'Berita & Agenda',
                'value' => Berita::query()->count(),
                'meta' => Berita::query()->published()->count() . ' terbit',
                'icon' => 'megaphone',
                'route' => route('admin.berita.index'),
            ],
        ];

        if ($isAdmin) {
            $ringkasan[] = ['label' => 'Fasilitas Kampus', 'value' => Fasilitas::query()->count(), 'meta' => 'unit & lab praktik', 'icon' => 'building', 'route' => route('admin.fasilitas.index')];
            $ringkasan[] = ['label' => 'Mitra Industri', 'value' => MitraIndustri::query()->count(), 'meta' => 'kerja sama aktif', 'icon' => 'handshake', 'route' => route('admin.mitra.index')];
            $ringkasan[] = ['label' => 'Jadwal PMB Aktif', 'value' => JadwalPmb::query()->where('is_active', true)->count(), 'meta' => 'gelombang dibuka', 'icon' => 'calendar', 'route' => route('admin.jadwal-pmb.index')];
            $ringkasan[] = ['label' => 'Pendaftar PMB', 'value' => PendaftarPmb::query()->count(), 'meta' => PendaftarPmb::query()->where('status', 'baru')->count() . ' belum diproses', 'icon' => 'clipboard-check', 'route' => route('admin.pendaftar.index')];
        } else {
            $ringkasan[] = ['label' => 'Galeri Media', 'value' => Gallery::query()->count(), 'meta' => Gallery::query()->where('is_featured', true)->count() . ' unggulan', 'icon' => 'photo', 'route' => route('admin.galeri.index')];
            $ringkasan[] = ['label' => 'Paket Wisata Edukasi', 'value' => TourPackage::query()->count(), 'meta' => 'total paket', 'icon' => 'compass', 'route' => route('admin.tour-packages.index')];
            $ringkasan[] = ['label' => 'Pesan Kontak', 'value' => PesanKontak::query()->count(), 'meta' => PesanKontak::query()->where('status', 'baru')->count() . ' belum dibaca', 'icon' => 'inbox', 'route' => route('admin.pesan.index')];
        }

        $pesanTerbaru = PesanKontak::query()->latest()->limit(5)->get();

        $beritaTerbaru = Berita::query()
            ->with('user')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $paketPopuler = TourPackage::query()
            ->with('programStudi')
            ->withCount('galleries')
            ->orderBy('harga')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'ringkasan', 'pesanTerbaru', 'beritaTerbaru', 'paketPopuler', 'isAdmin'));
    }
}
