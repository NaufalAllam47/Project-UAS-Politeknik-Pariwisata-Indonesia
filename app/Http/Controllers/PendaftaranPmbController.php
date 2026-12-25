<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranPmbRequest;
use App\Models\JadwalPmb;
use App\Models\PendaftarPmb;
use App\Models\ProgramStudi;
use App\Support\Media;
use App\Support\SiteSettings;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PendaftaranPmbController extends Controller
{
    public function create(): View
    {
        $settings = SiteSettings::all();

        $jadwals = $this->hasTable('jadwal_pmbs')
            ? JadwalPmb::query()
                ->where('is_active', true)
                ->orderBy('tanggal_buka')
                ->get()
            : collect();

        $prodis = $this->hasTable('program_studis')
            ? ProgramStudi::query()
                ->where('is_active', true)
                ->orderBy('nama')
                ->get()
            : collect();

        $hasOpenSchedule = $jadwals->contains(
            static fn (JadwalPmb $jadwal) => $jadwal->status()['label'] === 'Sedang Dibuka'
        );

        $portalEksternal = Media::externalUrl($settings['link_pmb'] ?? null);
        $waKonsultasi = WhatsApp::link(
            'Halo Humas ' . ($settings['site_name'] ?? 'Politeknik Pariwisata Indonesia') . ', saya ingin bertanya tentang pendaftaran PMB.'
        );

        return view('pmb.daftar', compact(
            'jadwals',
            'prodis',
            'hasOpenSchedule',
            'portalEksternal',
            'waKonsultasi'
        ));
    }

    public function store(StorePendaftaranPmbRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        unset($validated['setuju'], $validated['website']);

        $validated['status'] = 'baru';

        try {
            $pendaftar = PendaftarPmb::query()->create($validated);
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Maaf, pendaftaran Anda belum dapat diproses saat ini. Periksa kembali data Anda atau hubungi tim PMB melalui WhatsApp.');
        }

        $pendaftar->load(['programStudi', 'jadwalPmb']);

        return redirect()
            ->route('pmb.daftar.sukses')
            ->with('pendaftaran', [
                'nomor_pendaftaran' => $pendaftar->nomor_pendaftaran,
                'nama_lengkap' => $pendaftar->nama_lengkap,
                'program_studi' => $pendaftar->programStudi?->nama,
                'jenjang' => $pendaftar->programStudi?->jenjang,
                'jadwal' => $pendaftar->jadwalPmb
                    ? trim($pendaftar->jadwalPmb->gelombang . ' - ' . $pendaftar->jadwalPmb->jalur_masuk)
                    : null,
                'email' => $pendaftar->email,
                'no_hp' => $pendaftar->no_hp,
                'status' => $pendaftar->status,
            ]);
    }

    public function sukses(Request $request): View|RedirectResponse
    {
        $pendaftaran = $request->session()->get('pendaftaran');

        if (! is_array($pendaftaran) || empty($pendaftaran['nomor_pendaftaran'])) {
            return redirect()->route('pmb.daftar.form');
        }

        $settings = SiteSettings::all();
        $waKonsultasi = WhatsApp::link(
            'Halo Humas ' . ($settings['site_name'] ?? 'Politeknik Pariwisata Indonesia')
            . ', saya telah mengirim pendaftaran PMB dengan nomor ' . $pendaftaran['nomor_pendaftaran'] . ' dan ingin bertanya.'
        );

        return view('pmb.daftar-sukses', compact('pendaftaran', 'waKonsultasi'));
    }
}
