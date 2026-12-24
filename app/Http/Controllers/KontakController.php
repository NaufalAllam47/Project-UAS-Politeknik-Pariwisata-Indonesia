<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePesanKontakRequest;
use App\Models\PesanKontak;
use App\Support\Media;
use App\Support\SiteSettings;
use App\Support\WhatsApp;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class KontakController extends Controller
{
    public function index(): View
    {
        $settings = SiteSettings::all();

        $waLink = WhatsApp::link('Halo Humas ' . ($settings['site_name'] ?? 'Politeknik Pariwisata Indonesia') . ', saya ingin menyampaikan pertanyaan.');
        $mapsEmbedUrl = Media::externalUrl($settings['maps_embed_url'] ?? null)
            ?? 'https://www.google.com/maps?q=Nusa+Dua,+Badung,+Bali&output=embed';
        $directionUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) ($settings['alamat_kampus'] ?? ''));

        return view('kontak', compact('settings', 'waLink', 'mapsEmbedUrl', 'directionUrl'));
    }

    public function store(StorePesanKontakRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        unset($validated['website']);

        try {
            PesanKontak::query()->create([
                'nama_pengirim' => $validated['nama_pengirim'],
                'email' => $validated['email'],
                'subjek' => $validated['subjek'],
                'pesan' => $validated['pesan'],
                'status' => 'baru',
            ]);
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Maaf, pesan Anda belum dapat dikirim saat ini. Silakan hubungi kami melalui WhatsApp atau email resmi.');
        }

        return redirect()
            ->to(route('kontak.index') . '#form-kontak')
            ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Tim Humas akan merespons dalam 1–2 hari kerja.');
    }
}
