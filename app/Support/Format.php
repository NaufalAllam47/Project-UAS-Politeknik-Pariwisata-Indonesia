<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeInterface;

class Format
{
    /**
     * Format Rupiah Indonesia, contoh: Rp 250.000
     */
    public static function rupiah(float|int|string|null $amount, int $decimals = 0): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), $decimals, ',', '.');
    }

    /**
     * Format tanggal ramah bahasa Indonesia.
     */
    public static function tanggal(DateTimeInterface|string|null $date, string $format = 'long'): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof CarbonInterface
            ? $date->copy()
            : Carbon::parse($date);

        $carbon->locale('id');

        return match ($format) {
            'short' => $carbon->translatedFormat('j M Y'),
            'full' => $carbon->translatedFormat('l, j F Y'),
            'datetime' => $carbon->translatedFormat('j F Y, H:i') . ' WITA',
            'month_year' => $carbon->translatedFormat('F Y'),
            default => $carbon->translatedFormat('j F Y'),
        };
    }

    /**
     * @return array{label: string, variant: string}
     */
    public static function kategoriBerita(?string $kategori): array
    {
        return match (strtolower((string) $kategori)) {
            'pengumuman' => ['label' => 'Pengumuman', 'variant' => 'warning'],
            'agenda' => ['label' => 'Agenda', 'variant' => 'success'],
            default => ['label' => 'Berita', 'variant' => 'navy'],
        };
    }

    /**
     * @return array{label: string, variant: string}
     */
    public static function kategoriGaleri(?string $kategori): array
    {
        return match (strtolower((string) $kategori)) {
            'praktik' => ['label' => 'Praktik', 'variant' => 'warning'],
            'event' => ['label' => 'Event', 'variant' => 'success'],
            'wisata_edukasi' => ['label' => 'Wisata Edukasi', 'variant' => 'gold'],
            default => ['label' => 'Fasilitas', 'variant' => 'navy'],
        };
    }

    /**
     * Pecah teks multi-baris menjadi array paragraf yang bersih.
     *
     * @return array<int, string>
     */
    public static function paragraphs(?string $text): array
    {
        $text = trim(strip_tags((string) $text));

        if ($text === '') {
            return [];
        }

        $parts = preg_split('/\R{2,}/u', $text) ?: [$text];

        return array_values(array_filter(array_map('trim', $parts), static fn ($part) => $part !== ''));
    }

    /**
     * Pecah teks berbasis baris/daftar menjadi array item.
     *
     * @return array<int, string>
     */
    public static function lines(?string $text): array
    {
        $text = trim((string) $text);

        if ($text === '') {
            return [];
        }

        // Dukung data JSON array dari pengaturan (misalnya daftar misi).
        if (str_starts_with($text, '[')) {
            $decoded = json_decode($text, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map(static fn ($item) => trim((string) $item), $decoded)));
            }
        }

        $parts = preg_split('/\R+/u', $text) ?: [$text];

        return array_values(array_filter(array_map(static fn ($part) => trim(ltrim($part, "-•* \t")), $parts)));
    }
}
