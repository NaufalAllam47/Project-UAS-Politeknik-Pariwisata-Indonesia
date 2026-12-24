<?php

namespace App\Support;

use App\Models\TourPackage;

class WhatsApp
{
    /**
     * Bangun tautan wa.me dengan pesan otomatis.
     */
    public static function link(?string $message = null, ?string $number = null): string
    {
        $raw = $number ?: SiteSettings::get('nomor_wa_humas', '6281234567890');
        $digits = preg_replace('/\D+/', '', (string) $raw) ?: '';

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        if ($digits === '') {
            $digits = '6281234567890';
        }

        $url = 'https://wa.me/' . $digits;

        if ($message !== null && trim($message) !== '') {
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    public static function displayNumber(?string $number = null): string
    {
        $raw = $number ?: SiteSettings::get('nomor_wa_humas', '6281234567890');
        $digits = preg_replace('/\D+/', '', (string) $raw) ?: '';

        if (str_starts_with($digits, '62')) {
            return '+62 ' . substr($digits, 2, 3) . '-' . substr($digits, 5, 4) . '-' . substr($digits, 9);
        }

        return $raw ?: '+62 812-3456-7890';
    }

    /**
     * Tautan pemesanan paket wisata edukasi dengan detail paket terisi otomatis.
     */
    public static function packageLink(TourPackage $package): string
    {
        $siteName = SiteSettings::get('site_name', 'Politeknik Pariwisata Indonesia');
        $lines = [
            'Halo Humas ' . $siteName . ',',
            'Saya ingin memesan paket wisata edukasi *' . $package->nama_paket . '*' . ($package->durasi ? ' (' . $package->durasi . ')' : '') . '.',
            'Harga: ' . Format::rupiah($package->harga) . ' per peserta.',
        ];

        if ($package->kapasitas_min) {
            $max = $package->kapasitas_max ?: $package->kapasitas_min;
            $lines[] = 'Rencana jumlah peserta: ' . $package->kapasitas_min . '–' . $max . ' orang.';
        }

        $lines[] = 'Mohon informasi ketersediaan jadwal dan prosedur pemesanan. Terima kasih.';

        return self::link(implode("\n", $lines));
    }
}
