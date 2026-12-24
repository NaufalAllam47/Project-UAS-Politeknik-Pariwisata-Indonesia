<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\TourPackage;
use App\Support\DemoContent;
use App\Support\Format;
use App\Support\SiteSettings;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    public function index(Request $request): View
    {
        $prodiFilter = trim((string) $request->query('prodi', ''));
        $durasiFilter = trim((string) $request->query('durasi', ''));

        if ($this->hasTable('tour_packages')) {
            $base = TourPackage::query()
                ->where('is_active', true)
                ->with('programStudi');

            $packages = (clone $base)
                ->when($prodiFilter !== '', function ($query) use ($prodiFilter) {
                    $query->whereHas('programStudi', fn ($sub) => $sub->where('slug', $prodiFilter));
                })
                ->when($durasiFilter !== '', fn ($query) => $query->where('durasi', $durasiFilter))
                ->orderBy('harga')
                ->get();

            $durasis = (clone $base)
                ->whereNotNull('durasi')
                ->pluck('durasi')
                ->filter()
                ->unique()
                ->sort()
                ->values();
        } else {
            $all = DemoContent::tourPackages();

            $packages = $all
                ->when($prodiFilter !== '', fn ($collection) => $collection->filter(
                    fn (TourPackage $package) => $package->programStudi?->slug === $prodiFilter
                ))
                ->when($durasiFilter !== '', fn ($collection) => $collection->filter(
                    fn (TourPackage $package) => $package->durasi === $durasiFilter
                ))
                ->sortBy('harga')
                ->values();

            $durasis = $all->pluck('durasi')->filter()->unique()->sort()->values();
        }

        if ($this->hasTable('program_studis')) {
            $prodis = ProgramStudi::query()
                ->where('is_active', true)
                ->orderBy('nama')
                ->get(['id', 'nama', 'slug', 'jenjang']);
        } else {
            $prodis = DemoContent::prodis();
        }

        $faqs = [
            [
                'q' => 'Siapa saja yang dapat memesan paket wisata edukasi?',
                'a' => 'Paket terbuka untuk rombongan sekolah (SD, SMP, SMA/SMK), perguruan tinggi, instansi pemerintah, perusahaan, komunitas, maupun masyarakat umum dengan jumlah peserta sesuai ketentuan paket.',
            ],
            [
                'q' => 'Bagaimana alur pemesanan paket?',
                'a' => 'Pilih paket yang diinginkan, klik tombol "Pesan via WhatsApp" untuk mengirim detail paket secara otomatis, lalu tim Humas akan mengonfirmasi ketersediaan jadwal, kuota, dan prosedur pembayaran.',
            ],
            [
                'q' => 'Apakah jadwal kunjungan dapat disesuaikan?',
                'a' => 'Jadwal dapat disesuaikan berdasarkan kalender akademik kampus dan ketersediaan instruktur. Diskusikan tanggal alternatif Anda bersama tim Humas melalui WhatsApp.',
            ],
            [
                'q' => 'Berapa jumlah peserta minimal dan maksimal?',
                'a' => 'Setiap paket memiliki kuota minimal dan maksimal yang tercantum pada kartu paket. Rombongan di bawah kuota minimal dapat berkonsultasi terlebih dahulu kepada Humas.',
            ],
            [
                'q' => 'Apakah tersedia fasilitas tambahan seperti transportasi dan konsumsi?',
                'a' => 'Konsumsi sesuai paket sudah termasuk dalam fasilitas. Untuk transportasi lokal, penginapan tambahan, atau kebutuhan khusus rombongan, silakan sampaikan saat konfirmasi pemesanan.',
            ],
        ];

        $settings = SiteSettings::all();
        $waKonsultasi = WhatsApp::link('Halo Humas ' . $settings['site_name'] . ', saya ingin berkonsultasi mengenai paket wisata edukasi untuk rombongan.');

        return view('wisata-edukasi.index', compact(
            'packages',
            'prodis',
            'durasis',
            'prodiFilter',
            'durasiFilter',
            'faqs',
            'waKonsultasi'
        ));
    }

    public function show(TourPackage $tourPackage): View
    {
        if (! $tourPackage->is_active) {
            abort(404);
        }

        if ($this->hasTable('tour_packages')) {
            $tourPackage->load(['programStudi', 'galleries']);

            $related = TourPackage::query()
                ->where('is_active', true)
                ->whereKeyNot($tourPackage->getKey())
                ->when($tourPackage->program_studi_id, function ($query) use ($tourPackage) {
                    $query->where('program_studi_id', $tourPackage->program_studi_id);
                })
                ->with('programStudi')
                ->orderBy('harga')
                ->limit(3)
                ->get();

            if ($related->isEmpty()) {
                $related = TourPackage::query()
                    ->where('is_active', true)
                    ->whereKeyNot($tourPackage->getKey())
                    ->with('programStudi')
                    ->orderBy('harga')
                    ->limit(3)
                    ->get();
            }
        } else {
            $related = DemoContent::tourPackages()
                ->where('id', '!=', $tourPackage->id)
                ->take(3)
                ->values();
        }

        $galleries = $tourPackage->galleries ?? collect();
        $fasilitas = is_array($tourPackage->fasilitas_termasuk) ? $tourPackage->fasilitas_termasuk : [];
        $deskripsiParagraphs = Format::paragraphs($tourPackage->deskripsi);
        $waLink = WhatsApp::packageLink($tourPackage);
        $waKonsultasi = WhatsApp::link('Halo Humas, saya ingin bertanya mengenai paket ' . $tourPackage->nama_paket . '.');

        return view('wisata-edukasi.show', compact(
            'tourPackage',
            'related',
            'galleries',
            'fasilitas',
            'deskripsiParagraphs',
            'waLink',
            'waKonsultasi'
        ));
    }
}
